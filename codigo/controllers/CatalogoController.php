<?php

namespace app\controllers;

use Yii;
use yii\base\DynamicModel;
use yii\data\ActiveDataProvider;
use yii\db\Connection;
use yii\db\IntegrityException;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CatalogoController extends Controller
{
    private const MACROS = ['Proteina_100g', 'Carbohidratos_100g', 'Grasas_100g'];

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [[
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => static fn () => Yii::$app->user->identity->puedeGestionarCatalogo(),
                ]],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index' => ['GET'], 'alimento' => ['GET', 'POST'], 'receta' => ['GET', 'POST'],
                    'eliminar-alimento' => ['POST'], 'eliminar-receta' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(string $tipo = 'alimentos'): string
    {
        $consulta = match ($tipo) {
            'alimentos' => (new Query())->from('Alimento')->orderBy(['Nombre' => SORT_ASC, 'Alimento_ID' => SORT_ASC]),
            'recetas' => $this->recetas()->select('d.*')->orderBy(['d.Titulo' => SORT_ASC, 'd.Receta_ID' => SORT_ASC]),
            default => throw new NotFoundHttpException('Sección de catálogo desconocida.'),
        };

        return $this->render('index', [
            'tipo' => $tipo,
            'registros' => new ActiveDataProvider([
                'query' => $consulta, 'key' => $tipo === 'alimentos' ? 'Alimento_ID' : 'Receta_ID', 'sort' => false,
            ]),
        ]);
    }

    public function actionAlimento(?int $id = null)
    {
        $campos = array_merge(['Nombre', 'Kcal_100g'], self::MACROS);
        $datos = $id === null ? array_fill_keys($campos, '') :
            (new Query())->select($campos)->from('Alimento')->where(['Alimento_ID' => $id])->one();
        if ($datos === false) {
            throw new NotFoundHttpException('Alimento no encontrado.');
        }

        $formulario = (new DynamicModel($datos))
            ->addRule('Nombre', 'trim')
            ->addRule($campos, 'required')
            ->addRule('Nombre', 'string', ['max' => 150])
            ->addRule(array_merge(['Kcal_100g'], self::MACROS), 'match', [
                'pattern' => '/\A[0-9]{1,5}(?:[.,][0-9]{1,2})?\z/',
            ])
            ->addRule(self::MACROS, function ($atributo) {
                if ((float) str_replace(',', '.', $this->$atributo) > 100) {
                    $this->addError($atributo, 'El valor debe estar entre 0 y 100 g.');
                }
            });

        if ($formulario->load(Yii::$app->request->post()) && $formulario->validate()) {
            $valores = $formulario->attributes;
            foreach (array_merge(['Kcal_100g'], self::MACROS) as $campo) {
                $valores[$campo] = str_replace(',', '.', $valores[$campo]);
            }

            $comando = Yii::$app->db->createCommand();
            if ($id === null) {
                $comando->insert('Alimento', $valores)->execute();
            } else {
                $comando->update('Alimento', $valores, ['Alimento_ID' => $id])->execute();
            }

            Yii::$app->session->setFlash('success', 'Alimento guardado.');
            return $this->redirect(['index']);
        }

        return $this->render('alimento', ['formulario' => $formulario, 'id' => $id]);
    }

    public function actionReceta(?int $id = null)
    {
        $usuario = Yii::$app->user->identity;
        $datos = $id === null ? ['Titulo' => '', 'Categoria' => '', 'Instrucciones' => ''] :
            $this->recetas()->select(['d.Titulo', 'd.Categoria', 'd.Instrucciones'])->andWhere(['c.Receta_ID' => $id])->one();
        if ($datos === false) {
            throw new NotFoundHttpException('Receta no encontrada.');
        }

        $alimentos = (new Query())->select('Nombre')->from('Alimento')->indexBy('Alimento_ID')->orderBy('Nombre')->column();
        $autores = $id === null && $usuario->esSuperAdministrador() ?
            (new Query())->select('u.Username')->from(['n' => 'Nutricionista'])
                ->innerJoin(['u' => 'Usuario'], 'u.Usuario_ID = n.Usuario_ID')
                ->where(['u.Activo' => 1])->indexBy('n.Usuario_ID')->orderBy('u.Username')->column() : null;
        $cantidades = $id === null ? [] : (new Query())->select('Cantidad_g')->from('Se_Cocina')
            ->where(['Receta_ID' => $id])->indexBy('Alimento_ID')->column();
        $formulario = (new DynamicModel($datos + ['cantidades' => $cantidades, 'autor' => null]))
            ->addRule(['Titulo', 'Categoria', 'Instrucciones'], 'trim')
            ->addRule(['Titulo', 'Categoria', 'Instrucciones', 'cantidades'], 'required')
            ->addRule('Titulo', 'string', ['max' => 200])
            ->addRule('Categoria', 'string', ['max' => 100])
            ->addRule('Instrucciones', 'string', ['max' => 16000])
            ->addRule('cantidades', function ($atributo) use ($alimentos) {
                if (!is_array($this->cantidades)) {
                    $this->addError($atributo, 'Selecciona los ingredientes de la receta.');
                    return;
                }
                $cantidades = array_filter($this->cantidades, static fn ($valor) => $valor !== '');
                if (!$cantidades) {
                    $this->addError($atributo, 'Indica la cantidad de al menos un ingrediente.');
                    return;
                }
                foreach ($cantidades as $alimento => $cantidad) {
                    if (!array_key_exists($alimento, $alimentos) || !is_string($cantidad) ||
                        !preg_match('/\A[0-9]{1,7}(?:[.,][0-9]{1,2})?\z/', $cantidad) ||
                        (float) str_replace(',', '.', $cantidad) <= 0) {
                        $this->addError($atributo, 'Introduce cantidades positivas con un máximo de dos decimales.');
                        return;
                    }
                }
            });
        if ($autores !== null) {
            $formulario->addRule('autor', 'required')->addRule('autor', 'in', ['range' => array_keys($autores)]);
        }

        if ($formulario->load(Yii::$app->request->post()) && $formulario->validate()) {
            $detalle = array_intersect_key($formulario->attributes, $datos);
            $autor = $autores === null ? $usuario->id : $formulario->autor;
            Yii::$app->db->transaction(function (Connection $bd) use ($id, $autor, $detalle, $formulario) {
                if ($id === null) {
                    $bd->createCommand()->insert('Receta1', ['Nutricionista_ID' => $autor])->execute();
                    $receta = $bd->getLastInsertID();
                    $bd->createCommand()->insert('Receta2', ['Receta_ID' => $receta] + $detalle)->execute();
                } else {
                    $receta = $id;
                    $bd->createCommand()->update('Receta2', $detalle, ['Receta_ID' => $receta])->execute();
                    $bd->createCommand()->delete('Se_Cocina', ['Receta_ID' => $receta])->execute();
                }

                $ingredientes = [];
                foreach ($formulario->cantidades as $alimento => $cantidad) {
                    if ($cantidad !== '') {
                        $ingredientes[] = [$alimento, $receta, str_replace(',', '.', $cantidad)];
                    }
                }
                $bd->createCommand()->batchInsert('Se_Cocina', ['Alimento_ID', 'Receta_ID', 'Cantidad_g'], $ingredientes)->execute();
            });

            Yii::$app->session->setFlash('success', 'Receta guardada.');
            return $this->redirect(['index', 'tipo' => 'recetas']);
        }

        return $this->render('receta', [
            'formulario' => $formulario, 'id' => $id, 'alimentos' => $alimentos, 'autores' => $autores,
        ]);
    }

    public function actionEliminarAlimento(int $id)
    {
        return $this->eliminar('Alimento', ['Alimento_ID' => $id], 'alimentos',
            'El alimento tiene recetas o ediciones asociadas y no se puede eliminar.');
    }

    public function actionEliminarReceta(int $id)
    {
        $usuario = Yii::$app->user->identity;
        $condicion = ['Receta_ID' => $id];
        if (!$usuario->esSuperAdministrador()) {
            $condicion['Nutricionista_ID'] = $usuario->id;
        }

        return $this->eliminar('Receta1', $condicion, 'recetas',
            'Esta receta está registrada en un diario y no se puede eliminar.');
    }

    private function recetas(): Query
    {
        $consulta = (new Query())->from(['c' => 'Receta1'])->innerJoin(['d' => 'Receta2'], 'c.Receta_ID = d.Receta_ID');
        $usuario = Yii::$app->user->identity;
        return $usuario->esSuperAdministrador() ? $consulta : $consulta->where(['c.Nutricionista_ID' => $usuario->id]);
    }

    private function eliminar(string $tabla, array $condicion, string $tipo, string $mensaje)
    {
        try {
            if (!Yii::$app->db->createCommand()->delete($tabla, $condicion)->execute()) {
                throw new NotFoundHttpException('Registro no encontrado.');
            }
            Yii::$app->session->setFlash('success', 'Registro eliminado.');
        } catch (IntegrityException $error) {
            if ((int) ($error->errorInfo[1] ?? 0) !== 1451) {
                throw $error;
            }
            Yii::$app->session->setFlash('error', $mensaje);
        }

        return $this->redirect(['index', 'tipo' => $tipo]);
    }
}

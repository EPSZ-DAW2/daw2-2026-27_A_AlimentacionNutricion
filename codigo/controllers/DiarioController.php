<?php

namespace app\controllers;

use app\models\ActividadFisica;
use app\models\Diario;
use DateTimeImmutable;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Query;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\DynamicModel;
use yii\validators\DateValidator;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class DiarioController extends SeguimientoController
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [[
                    'allow' => true,
                    'roles' => ['@'],
                    'matchCallback' => static fn () => Yii::$app->user->identity->puedeAccederA4(),
                ]],
            ],
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['cambiar-recordatorio' => ['POST'], 'editar-comida' => ['GET', 'POST'], 'eliminar-comida' => ['POST'], 'avisos' => ['GET'], 'marcar-aviso-visto' => ['POST']]],
        ];
    }

    public function actionPerfil()
    {
        $usuario = Yii::$app->user->identity;
        if (!$usuario->esSuperAdministrador()) {
            throw new ForbiddenHttpException();
        }

        $perfiles = (new Query())->select('u.Username')->from(['r' => 'Registrado'])
            ->innerJoin(['u' => 'Usuario'], 'u.Usuario_ID = r.Usuario_ID')
            ->indexBy('r.Usuario_ID')->addSelect('r.Usuario_ID')->orderBy('u.Username')->column();
        $clave = 'perfilA4:' . $usuario->id;
        if (Yii::$app->request->isPost) {
            $perfil = Yii::$app->request->post('perfil');
            if (!is_string($perfil) || !array_key_exists($perfil, $perfiles)) {
                throw new BadRequestHttpException('Selecciona un perfil registrado.');
            }
            Yii::$app->session->set($clave, (int) $perfil);
            return $this->redirect(['index']);
        }

        return $this->render('perfil', [
            'perfiles' => $perfiles,
            'seleccionado' => Yii::$app->session->get($clave),
        ]);
    }

    public function actionIndex()
    {
        $diario = new Diario($this->registradoId);
        $hoy = date('Y-m-d');
        $fecha = $this->fechaSeleccionada();
        $recetas = Diario::recetas();
        $momentos = ['Desayuno', 'Comida', 'Cena', 'Snack'];
        $comida = (new DynamicModel(['fecha' => $fecha, 'momento', 'receta']))
            ->addRule(['fecha', 'momento', 'receta'], 'required')
            ->addRule('fecha', 'date', ['format' => 'php:Y-m-d'])
            ->addRule('momento', 'in', ['range' => $momentos])
            ->addRule('receta', 'in', ['range' => array_keys($recetas)]);
        $agua = (new DynamicModel(['cantidad']))
            ->addRule('cantidad', 'required')
            ->addRule('cantidad', 'integer', ['min' => 1, 'max' => 2147483647]);
        $recordatorio = (new DynamicModel(['tipo', 'hora']))
            ->addRule(['tipo', 'hora'], 'required')
            ->addRule('tipo', 'in', ['range' => ['Comida', 'Agua']])
            ->addRule('hora', 'match', ['pattern' => '/\A(?:[01][0-9]|2[0-3]):[0-5][0-9]\z/']);

        $datos = Yii::$app->request->post();
        $formularios = [
            'Comida' => [$comida, fn () => $diario->guardarComida($comida)],
            'Agua' => [$agua, fn () => $diario->guardarAgua((int) $agua->cantidad)],
            'Recordatorio' => [$recordatorio, fn () => $diario->guardarRecordatorio($recordatorio->tipo, $recordatorio->hora)],
        ];
        foreach ($formularios as $nombre => [$modelo, $guardar]) {
            if ($modelo->load($datos, $nombre) && $modelo->validate()) {
                $guardar();
                Yii::$app->session->setFlash('success', 'Registro guardado.');
                $fechaGuardada = match ($nombre) {
                    'Comida' => $comida->fecha,
                    'Agua' => $hoy,
                    default => $fecha,
                };

                return $this->redirect(['index', 'fecha' => $fechaGuardada]);
            }
        }

        $resumen = $diario->resumenDelDia($fecha);
        return $this->render('index', [
            'comida' => $comida, 'agua' => $agua, 'recordatorio' => $recordatorio,
            'recetas' => $recetas, 'momentos' => array_combine($momentos, $momentos),
            'comidas' => new ActiveDataProvider([
                'query' => $diario->comidasDelDia($fecha),
                'key' => static fn ($fila) => $fila['Comida_ID'] . ':' . $fila['Titulo'],
            ]),
            'tomas' => $diario->aguaDelDia($fecha)->limit(10)->all(),
            'fecha' => $fecha, 'resumen' => $resumen, 'avisos' => $diario->recordatorios()->all(),
            'meta' => $diario->metaDelDia($fecha),
            'pendientes' => $diario->avisosPendientes(),
        ]);
    }

    public function actionEditarComida(int $id)
    {
        $diario = new Diario($this->registradoId);
        $comida = $diario->buscarComida($id);
        if ($comida === null) {
            throw new NotFoundHttpException('Comida no encontrada.');
        }

        $recetas = Diario::recetas();
        $momento = ucfirst(strtolower($comida['Momento']));
        $momentos = array_unique(['Desayuno', 'Comida', 'Cena', 'Snack', $momento]);
        $formulario = (new DynamicModel([
            'fecha' => $comida['Fecha'], 'momento' => $momento, 'recetas' => $comida['recetas'],
        ]))
            ->addRule(['fecha', 'momento', 'recetas'], 'required')
            ->addRule('fecha', 'date', ['format' => 'php:Y-m-d', 'strictDateFormat' => true])
            ->addRule('momento', 'in', ['range' => $momentos])
            ->addRule('recetas', 'each', ['rule' => ['in', 'range' => array_keys($recetas)]]);

        if ($formulario->load(Yii::$app->request->post()) && $formulario->validate()) {
            if (!$diario->actualizarComida($id, $formulario->fecha, $formulario->momento, $formulario->recetas)) {
                throw new NotFoundHttpException('Comida no encontrada.');
            }

            Yii::$app->session->setFlash('success', 'Comida actualizada.');
            return $this->redirect(['index', 'fecha' => $formulario->fecha]);
        }

        return $this->render('editar', [
            'formulario' => $formulario,
            'recetas' => $recetas,
            'momentos' => array_combine($momentos, $momentos),
            'fechaOriginal' => $comida['Fecha'],
        ]);
    }

    public function actionInforme()
    {
        if (!Yii::$app->request->isGet) {
            throw new \yii\web\MethodNotAllowedHttpException();
        }

        $periodo = Yii::$app->request->get('periodo', 'semana');
        if (!in_array($periodo, ['semana', 'mes'], true)) {
            throw new BadRequestHttpException('Selecciona una semana o un mes.');
        }

        $fecha = $this->fechaSeleccionada();
        $dia = new DateTimeImmutable($fecha);
        $inicio = $dia->modify($periodo === 'semana' ? 'monday this week' : 'first day of this month');
        $fin = $inicio->modify($periodo === 'semana' ? '+1 week' : '+1 month');
        $desde = $inicio->format('Y-m-d');
        $hasta = $fin->format('Y-m-d');
        $usuario = $this->registradoId;
        $diario = new Diario($usuario);
        $actividad = (new ActividadFisica($usuario))->historial()
            ->andWhere(['>=', 'd.Fecha', $desde])
            ->andWhere(['<', 'd.Fecha', $hasta]);
        $totalesActividad = (clone $actividad)->orderBy([])->select([
            'minutos' => 'COALESCE(SUM(d.Duracion), 0)',
            'kcal' => 'COALESCE(SUM(d.Kcal), 0)',
        ])->one();

        return $this->render('informe', [
            'periodo' => $periodo,
            'fecha' => $fecha,
            'inicio' => $inicio,
            'fin' => $fin,
            'consumo' => $diario->resumenDelPeriodo($desde, $hasta),
            'metas' => $diario->metasDelPeriodo($desde, $hasta),
            'totalesActividad' => $totalesActividad,
            'actividades' => new ActiveDataProvider([
                'query' => $actividad,
                'key' => 'Actividad_ID',
                'sort' => false,
                'pagination' => ['pageSize' => 20],
            ]),
        ]);
    }

    public function actionEliminarComida(int $id)
    {
        $fecha = $this->fechaSeleccionada();
        $diario = new Diario($this->registradoId);
        if (!$diario->eliminarComida($id)) {
            throw new NotFoundHttpException('Comida no encontrada.');
        }

        Yii::$app->session->setFlash('success', 'Comida eliminada.');
        return $this->redirect(['index', 'fecha' => $fecha]);
    }

    public function actionCambiarRecordatorio(int $id)
    {
        $fecha = $this->fechaSeleccionada();
        (new Diario($this->registradoId))->cambiarRecordatorio($id);

        return $this->redirect(['index', 'fecha' => $fecha]);
    }

    public function actionAvisos()
    {
        Yii::$app->response->headers->set('Cache-Control', 'no-store');
        $diario = new Diario($this->registradoId);

        return $this->renderPartial('_avisos', [
            'pendientes' => $diario->avisosPendientes(),
            'fecha' => $this->fechaSeleccionada(),
        ]);
    }

    public function actionMarcarAvisoVisto(int $id)
    {
        $fecha = $this->fechaSeleccionada();
        $diario = new Diario($this->registradoId);
        $diario->marcarAvisoVisto($id);

        return $this->redirect(['index', 'fecha' => $fecha]);
    }

    private function fechaSeleccionada(): string
    {
        $fecha = Yii::$app->request->get('fecha', date('Y-m-d'));
        $validador = new DateValidator(['format' => 'php:Y-m-d', 'strictDateFormat' => true]);

        if (!is_string($fecha) || !$validador->validate($fecha)) {
            throw new BadRequestHttpException('Selecciona una fecha válida.');
        }

        return $fecha;
    }
}

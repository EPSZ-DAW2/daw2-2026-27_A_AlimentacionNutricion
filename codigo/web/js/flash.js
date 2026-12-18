/*!
 * Auto-cierre de las notificaciones flash (alertas de sesión) a los 5 segundos.
 * Solo afecta a las alertas generadas por app\widgets\Alert (clase .app-flash),
 * no a otros avisos de la interfaz como los recordatorios del diario.
 */
(() => {
    'use strict'

    const DELAY = 5000
    const TRANSITION_FALLBACK = 450

    const closeAlert = (alert) => {
        if (!alert.isConnected) return
        if (window.bootstrap && window.bootstrap.Alert) {
            window.bootstrap.Alert.getOrCreateInstance(alert).close()
        } else {
            alert.remove()
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.app-flash.alert-dismissible').forEach((alert) => {
            window.setTimeout(() => {
                if (!alert.isConnected) return

                alert.classList.add('app-flash-hide')

                let closed = false
                const closeOnce = () => {
                    if (closed) return
                    closed = true
                    closeAlert(alert)
                }

                alert.addEventListener('transitionend', closeOnce, { once: true })
                window.setTimeout(closeOnce, TRANSITION_FALLBACK)
            }, DELAY)
        })
    })
})()

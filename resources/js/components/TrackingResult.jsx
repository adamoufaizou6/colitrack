import React, { lazy, Suspense, Component } from 'react';

const TrackingMap = lazy(() => import('./TrackingMap'));

const STATUS_COLORS = {
    prepare:  { bg: 'bg-gray-100',   text: 'text-gray-700',   dot: 'bg-gray-400',   icon: '📦' },
    charge:   { bg: 'bg-yellow-100', text: 'text-yellow-800', dot: 'bg-yellow-500', icon: '🏗️' },
    en_route: { bg: 'bg-blue-100',   text: 'text-blue-800',   dot: 'bg-blue-500',   icon: '🚛' },
    arrive:   { bg: 'bg-purple-100', text: 'text-purple-800', dot: 'bg-purple-500', icon: '🏁' },
    livre:    { bg: 'bg-green-100',  text: 'text-green-800',  dot: 'bg-green-500',  icon: '✅' },
};

class MapErrorBoundary extends Component {
    constructor(props) {
        super(props);
        this.state = { hasError: false };
    }
    static getDerivedStateFromError() {
        return { hasError: true };
    }
    render() {
        if (this.state.hasError) {
            return (
                <div className="bg-gray-50 rounded-2xl p-5 text-center text-gray-400 text-sm border border-gray-100">
                    Carte non disponible — itinéraire : {this.props.origin} → {this.props.destination}
                </div>
            );
        }
        return this.props.children;
    }
}

function StatusBadge({ status, label }) {
    const c = STATUS_COLORS[status] ?? STATUS_COLORS.prepare;
    return (
        <span className={`inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm font-medium ${c.bg} ${c.text}`}>
            <span>{c.icon}</span> {label}
        </span>
    );
}

function formatDate(iso) {
    return new Date(iso).toLocaleDateString('fr-FR', {
        day: '2-digit', month: 'long', year: 'numeric',
        hour: '2-digit', minute: '2-digit',
    });
}

export default function TrackingResult({ data }) {
    const { shipment, events } = data;
    const c = STATUS_COLORS[shipment.current_status] ?? STATUS_COLORS.prepare;

    return (
        <div className="space-y-6">
            {/* Shipment card */}
            <div className="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div className={`${c.bg} px-6 py-4 flex items-center justify-between`}>
                    <div>
                        <p className="text-xs text-gray-500 mb-1">N° de suivi</p>
                        <p className="text-lg font-mono font-bold text-gray-800">
                            {shipment.tracking_number}
                        </p>
                    </div>
                    <StatusBadge status={shipment.current_status} label={shipment.status_label} />
                </div>

                <div className="px-6 py-5 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p className="text-gray-400 mb-0.5">Type</p>
                        <p className="font-medium text-gray-700">{shipment.type_label}</p>
                    </div>
                    {shipment.description && (
                        <div>
                            <p className="text-gray-400 mb-0.5">Contenu</p>
                            <p className="font-medium text-gray-700">{shipment.description}</p>
                        </div>
                    )}
                    <div>
                        <p className="text-gray-400 mb-0.5">De</p>
                        <p className="font-medium text-gray-700">📍 {shipment.origin}</p>
                    </div>
                    <div>
                        <p className="text-gray-400 mb-0.5">Vers</p>
                        <p className="font-medium text-gray-700">📍 {shipment.destination}</p>
                    </div>
                    <div>
                        <p className="text-gray-400 mb-0.5">Destinataire</p>
                        <p className="font-medium text-gray-700">{shipment.recipient_name}</p>
                    </div>
                    <div>
                        <p className="text-gray-400 mb-0.5">Enregistré le</p>
                        <p className="font-medium text-gray-700">{formatDate(shipment.created_at)}</p>
                    </div>
                </div>
            </div>

            {/* Map — isolée dans un ErrorBoundary */}
            <MapErrorBoundary origin={shipment.origin} destination={shipment.destination}>
                <Suspense fallback={
                    <div className="bg-gray-50 rounded-2xl h-40 flex items-center justify-center text-gray-400 text-sm">
                        Chargement de la carte…
                    </div>
                }>
                    <TrackingMap
                        origin={shipment.origin}
                        destination={shipment.destination}
                        events={events}
                    />
                </Suspense>
            </MapErrorBoundary>

            {/* Timeline */}
            {events.length > 0 && (
                <div className="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 className="font-semibold text-gray-800 mb-6">Historique des étapes</h3>
                    <ol className="relative border-l-2 border-gray-100 space-y-6 ml-2">
                        {events.map((ev) => {
                            const ec = STATUS_COLORS[ev.status] ?? STATUS_COLORS.prepare;
                            return (
                                <li key={ev.id} className="ml-5">
                                    <span className={`absolute -left-[11px] w-5 h-5 rounded-full border-2 border-white ${ec.dot}`} />
                                    <div className="flex items-start justify-between gap-4">
                                        <div>
                                            <StatusBadge status={ev.status} label={ev.status_label} />
                                            <p className="text-sm text-gray-600 mt-1">📍 {ev.location}</p>
                                            {ev.description && (
                                                <p className="text-sm text-gray-500 mt-0.5 italic">{ev.description}</p>
                                            )}
                                        </div>
                                        <p className="text-xs text-gray-400 whitespace-nowrap">
                                            {formatDate(ev.happened_at)}
                                        </p>
                                    </div>
                                </li>
                            );
                        })}
                    </ol>
                </div>
            )}

            {events.length === 0 && (
                <div className="bg-gray-50 rounded-2xl p-6 text-center text-gray-500">
                    Aucune étape enregistrée pour le moment.
                </div>
            )}
        </div>
    );
}

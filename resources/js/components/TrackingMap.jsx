import React, { useMemo } from 'react';
import { MapContainer, TileLayer, Marker, Polyline, Popup } from 'react-leaflet';
import L from 'leaflet';

// Fix Leaflet default icon (Vite bundle ne copie pas les images automatiquement)
if (L.Icon && L.Icon.Default) {
    delete L.Icon.Default.prototype._getIconUrl;
    L.Icon.Default.mergeOptions({
        iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
        iconUrl:       'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        shadowUrl:     'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
    });
}

const CITIES = {
    'Cotonou':              [6.3703,  2.3912],
    'Port de Cotonou':      [6.3500,  2.4200],
    'Terminal à conteneurs – Cotonou': [6.3480, 2.4150],
    'Porto-Novo':           [6.4969,  2.6289],
    'Parakou':              [9.3370,  2.6276],
    'Natitingou':           [10.3000, 1.3833],
    'Malanville':           [11.8667, 3.3833],
    'Savè':                 [8.0333,  2.4667],
    'Bohicon':              [7.1833,  2.0667],
    'Abomey':               [7.1833,  1.9833],
    'Lokossa':              [6.9333,  1.7167],
    'Kandi':                [11.1333, 2.9333],
    'Djougou':              [9.7000,  1.6667],
    'Dassa-Zoumè':          [7.7667,  2.1833],
    'Ouidah':               [6.3600,  2.0900],
    'Abomey-Calavi':        [6.4489,  2.3550],
};

function findCoords(cityName) {
    if (!cityName) return null;
    if (CITIES[cityName]) return CITIES[cityName];
    const key = Object.keys(CITIES).find(k =>
        cityName.toLowerCase().includes(k.toLowerCase()) ||
        k.toLowerCase().includes(cityName.toLowerCase())
    );
    return key ? CITIES[key] : null;
}

const destIcon = new L.Icon({
    iconUrl:   'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-orange.png',
    shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
    iconSize:     [25, 41],
    iconAnchor:   [12, 41],
    popupAnchor:  [1, -34],
    shadowSize:   [41, 41],
});

export default function TrackingMap({ origin, destination, events = [] }) {
    const originCoords = useMemo(() => findCoords(origin), [origin]);
    const destCoords   = useMemo(() => findCoords(destination), [destination]);

    const waypoints = useMemo(() =>
        events.map(e => findCoords(e.location)).filter(Boolean),
        [events]
    );

    if (!originCoords || !destCoords) return null;

    const center = [
        (originCoords[0] + destCoords[0]) / 2,
        (originCoords[1] + destCoords[1]) / 2,
    ];

    const routePoints = [originCoords, ...waypoints, destCoords];

    return (
        <div className="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div className="px-6 py-4 border-b border-gray-100">
                <h3 className="font-semibold text-gray-800">
                    Itinéraire : {origin} → {destination}
                </h3>
            </div>
            <MapContainer
                center={center}
                zoom={6}
                style={{ height: '340px', width: '100%' }}
                scrollWheelZoom={false}
            >
                <TileLayer
                    attribution='© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                    url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                />

                <Polyline
                    positions={routePoints}
                    color="#ea580c"
                    weight={4}
                    opacity={0.75}
                    dashArray="8 4"
                />

                <Marker position={originCoords}>
                    <Popup><b>Départ</b><br />{origin}</Popup>
                </Marker>

                <Marker position={destCoords} icon={destIcon}>
                    <Popup><b>Destination</b><br />{destination}</Popup>
                </Marker>

                {waypoints.map((wp, i) => (
                    <Marker key={i} position={wp}>
                        <Popup>{events[i]?.location ?? 'Étape'}</Popup>
                    </Marker>
                ))}
            </MapContainer>
        </div>
    );
}

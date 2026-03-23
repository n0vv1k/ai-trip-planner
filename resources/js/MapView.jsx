import React, { useEffect } from 'react';
import {
    MapContainer,
    TileLayer,
    Marker,
    Popup,
    Polyline,
    useMap,
} from 'react-leaflet';
import L from 'leaflet';

function FitBounds({ points }) {
    const map = useMap();

    useEffect(() => {
        if (!points || points.length === 0) {
            return;
        }

        const bounds = L.latLngBounds(points.map((point) => [point.lat, point.lng]));
        map.fitBounds(bounds, { padding: [40, 40] });
    }, [points, map]);

    return null;
}

function createNumberedIcon(orderIndex) {
    return L.divIcon({
        className: 'custom-numbered-marker-wrapper',
        html: `<div class="custom-numbered-marker">${orderIndex}</div>`,
        iconSize: [36, 36],
        iconAnchor: [18, 18],
        popupAnchor: [0, -18],
    });
}

export default function MapView({ points = [] }) {
    const normalizedPoints = points
        .filter((point) => point && point.lat !== null && point.lng !== null)
        .map((point) => ({
            ...point,
            lat: Number(point.lat),
            lng: Number(point.lng),
        }))
        .filter((point) => !Number.isNaN(point.lat) && !Number.isNaN(point.lng));

    if (normalizedPoints.length === 0) {
        return (
            <div className="map-wrapper">
                <div className="map-empty">
                    Нет координат для отображения карты.
                </div>
            </div>
        );
    }

    const defaultCenter = [normalizedPoints[0].lat, normalizedPoints[0].lng];
    const polylinePositions = normalizedPoints.map((point) => [point.lat, point.lng]);

    return (
        <div className="map-wrapper">
            <MapContainer
                center={defaultCenter}
                zoom={13}
                scrollWheelZoom={true}
                className="map-container"
            >
                <TileLayer
                    attribution="&copy; OpenStreetMap contributors"
                    url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                />

                <FitBounds points={normalizedPoints} />

                {normalizedPoints.map((point) => (
                    <Marker
                        key={point.id}
                        position={[point.lat, point.lng]}
                        icon={createNumberedIcon(point.order_index)}
                    >
                        <Popup>
                            <strong>
                                {point.order_index}. {point.title}
                            </strong>
                            <br />
                            {point.address}
                        </Popup>
                    </Marker>
                ))}

                {polylinePositions.length > 1 && (
                    <Polyline positions={polylinePositions} />
                )}
            </MapContainer>
        </div>
    );
}
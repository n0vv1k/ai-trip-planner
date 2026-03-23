import React, { useState } from 'react';
import MapView from './MapView';
import RouteHistory from './RouteHistory';

export default function MainApp() {
    const [prompt, setPrompt] = useState('');
    const [routeData, setRouteData] = useState(null);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [refreshHistoryKey, setRefreshHistoryKey] = useState(0);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        setRouteData(null);
        setLoading(true);

        try {
            const response = await fetch('/api/routes/generate', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                },
                body: JSON.stringify({ prompt }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Ошибка при генерации маршрута');
            }

            setRouteData(data.data);
            setRefreshHistoryKey((prev) => prev + 1);
        } catch (err) {
            setError(err.message || 'Что-то пошло не так');
        } finally {
            setLoading(false);
        }
    };

    const selectedTitle = routeData?.route_title || routeData?.title;
    const selectedPoints = Array.isArray(routeData?.points) ? routeData.points : [];

    const buildPointMapLink = (point) => {
        if (!point) {
            return '#';
        }

        if (point.lat !== null && point.lng !== null && point.lat !== undefined && point.lng !== undefined) {
            return `https://www.google.com/maps?q=${point.lat},${point.lng}`;
        }

        return `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(point.address || point.title)}`;
    };

    const buildRouteMapLink = (points) => {
        if (!points || points.length === 0) {
            return '#';
        }

        const normalized = points.filter(
            (point) =>
                point &&
                point.lat !== null &&
                point.lng !== null &&
                point.lat !== undefined &&
                point.lng !== undefined
        );

        if (normalized.length < 2) {
            return buildPointMapLink(points[0]);
        }

        const origin = `${normalized[0].lat},${normalized[0].lng}`;
        const destination = `${normalized[normalized.length - 1].lat},${normalized[normalized.length - 1].lng}`;
        const waypoints = normalized
            .slice(1, -1)
            .map((point) => `${point.lat},${point.lng}`)
            .join('|');

        let url = `https://www.google.com/maps/dir/?api=1&origin=${encodeURIComponent(origin)}&destination=${encodeURIComponent(destination)}`;

        if (waypoints) {
            url += `&waypoints=${encodeURIComponent(waypoints)}`;
        }

        url += '&travelmode=walking';

        return url;
    };

    return (
        <div className="page">
            <div className="container">
                <h1>AI Trip Planner</h1>
                <p className="subtitle">
                    Введите пожелания, и приложение соберёт маршрут по городу.
                </p>

                <form onSubmit={handleSubmit} className="trip-form">
                    <textarea
                        value={prompt}
                        onChange={(e) => setPrompt(e.target.value)}
                        placeholder="Например: Хочу маршрут по Варшаве на 1 день с кофе, музеями и прогулкой"
                    />
                    <button type="submit" disabled={loading || !prompt.trim()}>
                        {loading ? 'Генерация...' : 'Сгенерировать маршрут'}
                    </button>
                </form>

                {error && <div className="error-box">{error}</div>}

                <div className="main-layout">
                    <RouteHistory
                        onSelectRoute={setRouteData}
                        refreshKey={refreshHistoryKey}
                        activeRouteId={routeData?.id}
                    />

                    <div>
                        {!routeData && (
                            <div className="empty-result-card">
                                <h2>Маршрут пока не выбран</h2>
                                <p>
                                    Сгенерируйте новый маршрут или выберите один из истории слева.
                                </p>
                            </div>
                        )}

                        {routeData && (
                            <div className="result-layout">
                                <div className="result-card">
                                    <div className="result-card-header">
                                        <div>
                                            <h2>{selectedTitle}</h2>
                                            <p>{routeData.summary}</p>
                                        </div>

                                        <a
                                            href={buildRouteMapLink(selectedPoints)}
                                            target="_blank"
                                            rel="noreferrer"
                                            className="maps-link-btn"
                                        >
                                            Открыть маршрут в Google Maps
                                        </a>
                                    </div>

                                    <div className="points-list">
                                        {selectedPoints.map((point) => (
                                            <div key={point.id} className="point-card">
                                                <div className="point-order">
                                                    {point.order_index}
                                                </div>

                                                {point.image_url && (
                                                    <img
                                                        src={point.image_url}
                                                        alt={point.title}
                                                        className="point-image"
                                                    />
                                                )}

                                                <div className="point-content">
                                                    <h3>{point.title}</h3>
                                                    <p>{point.description}</p>
                                                    <small>{point.address}</small>

                                                    <div className="point-actions">
                                                        <a
                                                            href={buildPointMapLink(point)}
                                                            target="_blank"
                                                            rel="noreferrer"
                                                            className="point-map-link"
                                                        >
                                                            Открыть точку
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </div>

                                <MapView points={selectedPoints} />
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
}
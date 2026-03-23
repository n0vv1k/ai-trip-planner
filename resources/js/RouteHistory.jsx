import React, { useEffect, useState } from 'react';

export default function RouteHistory({ onSelectRoute, refreshKey, activeRouteId }) {
    const [routes, setRoutes] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');

    const loadRoutes = async () => {
        setLoading(true);
        setError('');

        try {
            const response = await fetch('/api/routes', {
                headers: {
                    Accept: 'application/json',
                },
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Не удалось загрузить историю маршрутов');
            }

            setRoutes(data.data || []);
        } catch (err) {
            setError(err.message || 'Ошибка загрузки');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        loadRoutes();
    }, [refreshKey]);

    const handleDelete = async (event, routeId) => {
        event.stopPropagation();

        const confirmed = window.confirm('Удалить этот маршрут?');
        if (!confirmed) {
            return;
        }

        try {
            const response = await fetch(`/api/routes/${routeId}`, {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                },
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Не удалось удалить маршрут');
            }

            setRoutes((prevRoutes) => prevRoutes.filter((route) => route.id !== routeId));
        } catch (err) {
            alert(err.message || 'Ошибка удаления');
        }
    };

    return (
        <div className="history-card">
            <div className="history-header">
                <h3>История маршрутов</h3>
                <button type="button" className="history-refresh-btn" onClick={loadRoutes}>
                    Обновить
                </button>
            </div>

            {loading && <p className="history-status">Загрузка маршрутов...</p>}

            {!loading && error && <p className="history-status history-error">{error}</p>}

            {!loading && !error && routes.length === 0 && (
                <p className="history-status">Пока нет сохранённых маршрутов.</p>
            )}

            {!loading && !error && routes.length > 0 && (
                <div className="history-list">
                    {routes.map((route) => (
                        <div
                            key={route.id}
                            className={`history-item ${activeRouteId === route.id ? 'active' : ''}`}
                            onClick={() => onSelectRoute(route)}
                        >
                            <div className="history-item-top">
                                <strong>{route.title}</strong>
                                <button
                                    type="button"
                                    className="delete-btn"
                                    onClick={(event) => handleDelete(event, route.id)}
                                >
                                    Удалить
                                </button>
                            </div>

                            <p className="history-summary">{route.summary}</p>

                            <div className="history-meta">
                                <span>{route.city || 'Без города'}</span>
                                <span>{route.points?.length || 0} точек</span>
                                <span>
                                    {new Date(route.created_at).toLocaleDateString('ru-RU', {
                                        day: 'numeric',
                                        month: 'long',
                                        year: 'numeric',
                                    })}
                                </span>
                            </div>
                        </div>
                    ))}
                </div>
            )}
        </div>
    );
}
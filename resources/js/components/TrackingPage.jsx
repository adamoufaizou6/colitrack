import React, { useState } from 'react';
import TrackingResult from './TrackingResult';

export default function TrackingPage() {
    const [input, setInput]       = useState('');
    const [result, setResult]     = useState(null);
    const [loading, setLoading]   = useState(false);
    const [error, setError]       = useState('');

    async function handleSearch(e) {
        e.preventDefault();
        const q = input.trim().toUpperCase();
        if (!q) return;

        setLoading(true);
        setResult(null);
        setError('');

        try {
            const res = await fetch(`/api/track/${encodeURIComponent(q)}`);
            const data = await res.json();

            if (!data.found) {
                setError('Aucun envoi trouvé pour ce numéro. Vérifiez et réessayez.');
            } else {
                setResult(data);
            }
        } catch {
            setError('Erreur de connexion. Veuillez réessayer.');
        } finally {
            setLoading(false);
        }
    }

    return (
        <div className="min-h-screen bg-gradient-to-br from-orange-50 to-white">
            {/* Header */}
            <header className="bg-orange-600 text-white shadow-lg">
                <div className="max-w-4xl mx-auto px-4 py-5 flex items-center gap-4">
                    <div className="w-12 h-12 bg-white rounded-full flex items-center justify-center">
                        <span className="text-orange-600 font-black text-lg">CT</span>
                    </div>
                    <div>
                        <h1 className="text-xl font-bold">ColiTrack</h1>
                        <p className="text-orange-100 text-sm">Suivi de colis & conteneurs — Bénin</p>
                    </div>
                </div>
            </header>

            <main className="max-w-4xl mx-auto px-4 py-10">
                {/* Hero */}
                <div className="text-center mb-10">
                    <h2 className="text-3xl font-bold text-gray-800 mb-2">
                        Suivre mon envoi
                    </h2>
                    <p className="text-gray-500">
                        Entrez votre numéro de suivi pour connaître l'état de votre colis ou conteneur.
                    </p>
                </div>

                {/* Search */}
                <form onSubmit={handleSearch} className="flex gap-3 mb-8">
                    <input
                        type="text"
                        value={input}
                        onChange={e => setInput(e.target.value)}
                        placeholder="Ex: ATR-CLS-00123 ou ATR-CNT-00456"
                        className="flex-1 border border-gray-300 rounded-xl px-5 py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-orange-400 uppercase placeholder:normal-case"
                        autoFocus
                    />
                    <button
                        type="submit"
                        disabled={loading || !input.trim()}
                        className="bg-orange-600 hover:bg-orange-700 disabled:bg-orange-300 text-white font-semibold px-8 py-3 rounded-xl transition-colors"
                    >
                        {loading ? 'Recherche…' : 'Suivre'}
                    </button>
                </form>

                {/* Error */}
                {error && (
                    <div className="bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 mb-6 flex items-center gap-3">
                        <span className="text-xl">⚠️</span>
                        <span>{error}</span>
                    </div>
                )}

                {/* Result */}
                {result && <TrackingResult data={result} />}
            </main>

            <footer className="text-center text-gray-400 text-sm py-8 border-t mt-12">
                © {new Date().getFullYear()} ColiTrack — Transport & Manutention · Cotonou, Bénin
            </footer>
        </div>
    );
}

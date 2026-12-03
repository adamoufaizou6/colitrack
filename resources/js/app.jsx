import React from 'react';
import { createRoot } from 'react-dom/client';
import TrackingPage from './components/TrackingPage';

const el = document.getElementById('tracking-app');
if (el) {
    createRoot(el).render(<TrackingPage />);
}

import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import './index.css'
import App from './App.jsx'
import ErrorBoundary from './components/ErrorBoundary'
import { UiPreferencesProvider } from './contexts/UiPreferencesContext';
import { register } from './serviceWorkerRegistration';

createRoot(document.getElementById('root')).render(
  <StrictMode>
    <ErrorBoundary>
      <UiPreferencesProvider>
        <App />
      </UiPreferencesProvider>
    </ErrorBoundary>
  </StrictMode>,
)

register();

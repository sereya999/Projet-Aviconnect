import React from 'react';
import ReactDOM from 'react-dom/client';

function App() {
    return (
        <div style={{padding: 20, fontSize: 22}}>
            Bonjour, React fonctionne ! 🚀
        </div>
    );
}

ReactDOM.createRoot(document.getElementById('react-root')).render(<App />);

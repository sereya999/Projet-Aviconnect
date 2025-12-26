// resources/js/comments.jsx
import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import CommentsSection from './components/comments/CommentsSection';

// Fonction pour initialiser React
const initCommentsApp = () => {
    console.log('✅ React CommentsSection - Démarrage de l\'initialisation');
    
    const container = document.getElementById('react-comments-root');
    
    if (!container) {
        console.error('❌ Container #react-comments-root non trouvé');
        return;
    }

    // Récupérer les données
    const productId = container.dataset.productId;
    let initialComments = [];
    let currentUser = null;

    try {
        initialComments = JSON.parse(container.dataset.initialComments || '[]');
        currentUser = container.dataset.currentUser === 'null' 
            ? null 
            : JSON.parse(container.dataset.currentUser || 'null');
    } catch (error) {
        console.error('❌ Erreur de parsing JSON:', error);
        return;
    }

    console.log('📊 Données chargées:', {
        productId,
        commentCount: initialComments.length,
        user: currentUser ? currentUser.name : 'Non connecté'
    });

    try {
        const root = createRoot(container);
        root.render(
            <StrictMode>
                <CommentsSection 
                    productId={parseInt(productId)}
                    initialComments={initialComments}
                    currentUser={currentUser}
                />
            </StrictMode>
        );
        console.log('✅ React CommentsSection rendu avec succès');
    } catch (error) {
        console.error('❌ Erreur lors du rendu React:', error);
    }
};

// Initialiser quand le DOM est chargé
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCommentsApp);
} else {
    // DOM déjà chargé
    initCommentsApp();
}


// Export pour les tests
export default CommentsSection;
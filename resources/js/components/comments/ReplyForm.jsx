// // resources/js/components/comments/ReplyForm.jsx
// import  { useState } from 'react';

// const ReplyForm = ({ parentId, onSubmit, onCancel }) => {
//     const [content, setContent] = useState('');
//     const [loading, setLoading] = useState(false);

//     const handleSubmit = async (e) => {
//         e.preventDefault();
//         if (!content.trim()) return;

//         setLoading(true);
//         try {
//             await onSubmit(parentId, content);
//             setContent('');
//         } catch (error) {
//             console.error('Erreur:', error);
//         } finally {
//             setLoading(false);
//         }
//     };

//     return (
//         <form onSubmit={handleSubmit} className="reply-form">
//             <div className="mb-2">
//                 <textarea
//                     value={content}
//                     onChange={(e) => setContent(e.target.value)}
//                     placeholder="Écrire une réponse..."
//                     className="form-control form-control-sm"
//                     rows="2"
//                     disabled={loading}
//                 />
//             </div>
//             <div className="d-flex justify-content-end">
//                 <button 
//                     type="button" 
//                     className="btn btn-sm btn-secondary me-2"
//                     onClick={onCancel}
//                     disabled={loading}
//                 >
//                     Annuler
//                 </button>
//                 <button 
//                     type="submit" 
//                     className="btn btn-sm btn-primary"
//                     disabled={loading || !content.trim()}
//                 >
//                     {loading ? 'Envoi...' : 'Répondre'}
//                 </button>
//             </div>
//         </form>
//     );
// };

// export default ReplyForm;
import { useState } from 'react';

const ReplyForm = ({ parentId, onSubmit, onCancel, initialContent = '' }) => {
    const [content, setContent] = useState(initialContent);

    const handleSubmit = (e) => {
        e.preventDefault();
        if (!content.trim()) return;
        
        onSubmit(parentId, content); // ← Le parent (CommentsSection) gère la vérification auth
        setContent('');
    };

    return (
        <form onSubmit={handleSubmit} className="reply-form mt-2">
            <textarea
                value={content}
                onChange={(e) => setContent(e.target.value)}
                placeholder="Votre réponse..."
                className="form-control form-control-sm"
                rows="2"
                autoFocus
            />
            <div className="mt-2 d-flex gap-2">
               
                <button
                    type="button"
                    className="btn btn-sm btn-outline-secondary"
                    onClick={onCancel}
                >
                    Annuler
                </button>

                 <button type="submit" className="btn btn-sm btn-primary">
                    Répondre
                </button>
            </div>
        </form>
    );
};

export default ReplyForm;
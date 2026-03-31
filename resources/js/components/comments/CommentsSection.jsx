// resources/js/components/comments/CommentsSection.jsx
import  { useState, useEffect } from 'react';
import CommentList from './CommentList';
import ReplyForm from './ReplyForm';
import AuthRequiredModal from './AuthRequireModal';
import axios from 'axios';
import { ToastContainer, toast } from 'react-toastify';
import 'react-toastify/dist/ReactToastify.css';


const CommentsSection = ({ productId, initialComments = [], currentUser = null }) => {
    const [comments, setComments] = useState(initialComments);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);
    const [newComment, setNewComment] = useState('');
    const [showReplyFormFor, setShowReplyFormFor] = useState(null);
    const [editingId, setEditingId] = useState(null);
    const [editContent, setEditContent] = useState('');
    const [replyContents, setReplyContents] = useState({}); // Pour conserver le texte des réponses
    const [showAuthModal, setShowAuthModal] = useState(false);
    const [authMessage, setAuthMessage] = useState("Connectez-vous pour commenter");

    // Clé unique par produit pour le stockage local
    const storageKey = `pending_comment_${productId}`;

    // Configuration axios avec CSRF token
    useEffect(() => {
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        axios.defaults.headers.common['Accept'] = 'application/json';
        
    }, []);

    // === FONCTIONS TOAST PERSONNALISÉES ===
    const showSuccessToast = (message) => {
        toast.success(message, { position: "top-center" });
    };

    const showErrorToast = (message) => {
        toast.error(message, { position: "top-center" });
    };

    const showConfirmToast = (title, message, onConfirm, onCancel = () => {}) => {
        toast.warn(
            <div className="p-3 text-center">
                <p className="fw-bold mb-3">{title}</p>
                <p className="mb-4">{message}</p>
                <div className="d-flex gap-2 justify-content-center">
                    <button
                        className="btn btn-sm btn-secondary"
                        onClick={() => {
                            toast.dismiss();
                            onCancel();
                        }}
                    >
                        Annuler
                    </button>
                    <button
                        className="btn btn-sm btn-danger"
                        onClick={() => {
                            toast.dismiss();
                            onConfirm();
                        }}
                    >
                        Confirmer
                    </button>
                </div>
            </div>,
            {
                autoClose: false,
                closeButton: false,
                closeOnClick: false,
                draggable: false,
                position: "top-center",
            }
        );
    };


    // Fonction utilitaire pour mettre à jour récursivement les commentaires
    const updateCommentInTree = (comments, commentId, updateFn) => {
        return comments.map(comment => {
            if (comment.id === commentId) {
                return updateFn(comment);
            }
            if (comment.replies && comment.replies.length > 0) {
                return {
                    ...comment,
                    replies: updateCommentInTree(comment.replies, commentId, updateFn)
                };
            }
            return comment;
        });
    };

    // Ajouter un nouveau commentaire (sans parent_id)
//     const handleAddComment = async (e) => {
//         e.preventDefault();
//         if (!newComment.trim()) return;
// if (!currentUser) {
//             setAuthMessage("Connectez-vous pour ajouter votre commentaire");
//             setShowAuthModal(true);
//             // Option : sauvegarder le texte pour le restaurer après login
//             localStorage.setItem(`pending_comment_${productId}`, newComment);
//             return;
//         }

//         setLoading(true);
//         setError(null);

//         try {
//             const response = await axios.post(`/products/${productId}/reviews`, {
//                 comment: newComment,
//                 parent_id: null
//             });

//             const newCommentData = {
//                 ...response.data.review,
//                 is_liked_by_user: false,
//                 is_disliked_by_user: false,
//                 likes_count: 0,
//                 dislikes_count: 0,
//                 replies: []
//             };

//             setComments(prev => [newCommentData, ...prev]);
//             setNewComment('');
//             showSuccessToast('Commentaire ajouté !');
//             // Mettre à jour le compteur de commentaires
//             const countElement = document.querySelector('.comment-count');
//             if (countElement) {
//                 const currentCount = parseInt(countElement.textContent) || 0;
//                 countElement.textContent = currentCount + 1;
//             }

//         }catch (err) {
//     const message = err.response?.data?.message 
//         || err.response?.data 
//         || err.message 
//         || 'Erreur inconnue';

//     setError(message);
//     console.error('Détails erreur:', err.response?.data);
//     showErrorToast(message);
// } finally {
//         // TOUJOURS réactiver le formulaire, même en cas d'erreur
//         setLoading(false);
//     }
        
//     };

const handleAddComment = async (e) => {
        e.preventDefault();
        if (!newComment.trim()) return;

        // Utilisateur non connecté → on sauvegarde et on montre le modal
        if (!currentUser) {
            localStorage.setItem(storageKey, newComment);
            setAuthMessage("Connectez-vous pour publier votre commentaire");
            setShowAuthModal(true);
            return;
        }

        // Utilisateur connecté → on publie normalement
        setLoading(true);
        setError(null);

        try {
            const response = await axios.post(`/products/${productId}/reviews`, {
                comment: newComment,
                parent_id: null
            });

            // Succès → on nettoie le localStorage
            localStorage.removeItem(storageKey);

            const newCommentData = {
                ...response.data.review,
                is_liked_by_user: false,
                is_disliked_by_user: false,
                likes_count: 0,
                dislikes_count: 0,
                replies: []
            };

            setComments(prev => [newCommentData, ...prev]);
            setNewComment(''); // on vide le champ
            showSuccessToast('Commentaire publié !');

            // Mise à jour compteur
            const countElement = document.querySelector('.comment-count');
            if (countElement) {
                const currentCount = parseInt(countElement.textContent) || 0;
                countElement.textContent = currentCount + 1;
            }
        } catch (err) {
            const message = err.response?.data?.message || 'Erreur lors de la publication';
            showErrorToast(message);
            setError(message);
        } finally {
            setLoading(false);
        }
    };

    // Ajouter une réponse à un commentaire
    const handleAddReply = async (parentId, content) => {
        if (!currentUser) {
            setAuthMessage("Connectez-vous pour répondre à ce commentaire");
            setShowAuthModal(true);
            // Sauvegarde du contenu de la réponse
            setReplyContents(prev => ({ ...prev, [parentId]: content }));
            localStorage.setItem(`pending_reply_${parentId}`, content);
            return;
        }
        try {
            const response = await axios.post(`/products/${productId}/reviews`, {
                comment: content,
                parent_id: parentId
            });

            const newReply = {
                ...response.data.review,
                is_liked_by_user: false,
                is_disliked_by_user: false,
                likes_count: 0,
                dislikes_count: 0
            };

            // Trouver et mettre à jour le commentaire parent
            const addReplyToComment = (comments) => {
                return comments.map(comment => {
                    if (comment.id === parentId) {
                        return {
                            ...comment,
                            replies: [...(comment.replies || []), newReply]
                        };
                    }
                    if (comment.replies && comment.replies.length > 0) {
                        return {
                            ...comment,
                            replies: addReplyToComment(comment.replies)
                        };
                    }
                    return comment;
                });
            };

            setComments(addReplyToComment(comments));
            setShowReplyFormFor(null);
            showSuccessToast('Réponse ajoutée !');
            // Mettre à jour le compteur
            const countElement = document.querySelector('.comment-count');
            if (countElement) {
                const currentCount = parseInt(countElement.textContent) || 0;
                countElement.textContent = currentCount + 1;
            }

        }catch (err) {
    console.error('Erreur lors de l\'ajout de la réponse:', err);
    
    let message = 'Erreur lors de l\'ajout de la réponse';
    
    if (err.response?.data?.message) {
        message = err.response.data.message;
    } else if (err.response?.data?.errors) {
        // Erreurs de validation Laravel
        message = Object.values(err.response.data.errors).flat().join(' ');
    } else if (err.message) {
        message = err.message;
    }

    showErrorToast(message);
    setError(message);
}
    };

    // Modifier un commentaire
   const handleEditComment = async (commentId, content) => {
    try {
        await axios.put(`/reviews/${commentId}`, {
            comment: content
        });

        setComments(prev => updateCommentInTree(prev, commentId, 
            comment => ({ ...comment, comment: content })
        ));

        setEditingId(null);
        setEditContent('');
        showSuccessToast('Commentaire modifié avec succès.');

    } catch (err) {
        console.error('Erreur lors de la modification:', err);
        const message = err.response?.data?.message || 'Erreur lors de la modification';
        showErrorToast(message);
        setError(message);
    }
};


    // Supprimer un commentaire
const handleDeleteComment = async (commentId) => {
    // Toast de confirmation personnalisé
    const confirmationToastId = toast.warn(
        <div>
            <p className="mb-3">Voulez-vous vraiment supprimer ce commentaire ?</p>
            <div className="d-flex gap-2 justify-content-end">
                <button
                    className="btn btn-sm btn-secondary"
                    onClick={() => toast.dismiss(confirmationToastId)}
                >
                    Annuler
                </button>
                <button
                    className="btn btn-sm btn-danger"
                    onClick={async () => {
                        toast.dismiss(confirmationToastId); // ferme le toast de confirmation

                        try {
                            await axios.delete(`/reviews/${commentId}`);

                            // Mise à jour de l'arbre des commentaires
                            setComments(prevComments => {
                                const removeCommentAndPromoteReplies = (comments) => {
                                    return comments.reduce((acc, comment) => {
                                        if (comment.id === commentId) {
                                            const replies = comment.replies || [];
                                            return [...acc, ...replies];
                                        }
                                        if (comment.replies && comment.replies.length > 0) {
                                            const updatedReplies = removeCommentAndPromoteReplies(comment.replies);
                                            return [...acc, { ...comment, replies: updatedReplies }];
                                        }
                                        return [...acc, comment];
                                    }, []);
                                };
                                return removeCommentAndPromoteReplies(prevComments);
                            });

                            // Mise à jour du compteur
                            const countElement = document.querySelector('.comment-count');
                            if (countElement) {
                                const currentCount = parseInt(countElement.textContent) || 0;
                                countElement.textContent = Math.max(0, currentCount - 1);
                            }

                            showSuccessToast('Commentaire supprimé avec succès.');

                        } catch (err) {
                            console.error('Erreur lors de la suppression:', err);
                            const message = err.response?.data?.message || 'Impossible de supprimer ce commentaire';
                            showErrorToast(message);
                        }
                    }}
                >
                    Supprimer
                </button>
            </div>
        </div>,
        {
            autoClose: false,        // ne se ferme pas tout seul
            closeButton: false,      // pas de croix
            closeOnClick: false,     // ne se ferme pas au clic
            draggable: false,
        }
    );
};


const handleReport = (commentId) => {
    const reasons = [
        { value: 'spam', label: 'Spam ou arnaque' },
        { value: 'harassment', label: 'Harcèlement ou insulte' },
        { value: 'inappropriate', label: 'Contenu inapproprié' },
        { value: 'other', label: 'Autre' }
    ];

    let selectedReason = reasons[0].value;
    let additionalComment = '';

    const toastId = toast.warn(
        <div className="p-2">
            <p className="mb-3 fw-bold">Signaler ce commentaire</p>
            <div className="mb-3">
                <label className="form-label small fw-medium">Motif :</label>
                <select 
                    className="form-select form-select-sm"
                    onChange={(e) => selectedReason = e.target.value}
                    defaultValue={selectedReason}
                >
                    {reasons.map(r => (
                        <option key={r.value} value={r.value}>{r.label}</option>
                    ))}
                </select>
            </div>
            <div className="mb-3">
                <label className="form-label small fw-medium">Commentaire (facultatif)</label>
                <textarea
                    className="form-control form-control-sm"
                    rows="2"
                    placeholder="Précisez si besoin..."
                    onChange={(e) => additionalComment = e.target.value}
                />
            </div>
            <div className="d-flex gap-2 justify-content-end">
                <button
                    className="btn btn-sm btn-secondary"
                    onClick={() => toast.dismiss(toastId)}
                >
                    Annuler
                </button>
                <button
                    className="btn btn-sm btn-danger"
                    onClick={async () => {
                        toast.dismiss(toastId);
                        try {
                            await axios.post(`/reviews/${commentId}/report`, {
                                reason: selectedReason,
                                details: additionalComment
                            });
                            showSuccessToast('Commentaire signalé avec succès. Merci !');
                        } catch (err) {
                            const msg = err.response?.data?.message || 'Erreur lors du signalement';
                            showErrorToast(msg);
                        }
                    }}
                >
                    Signaler
                </button>
            </div>
        </div>,
        {
            autoClose: false,
            closeButton: false,
            closeOnClick: false,
            draggable: false,
        }
    );
};

   
    // Gérer les likes/dislikes de commentaires
    const handleVote = async (commentId, type) => {
    if (!currentUser) {
        window.location.href = '/login';
        return;
    }

    try {
        const response = await axios.post(`/reviews/${commentId}/vote`, {
            type // 'like' ou 'dislike'
        });

        const {
           is_liked_by_user,
          is_disliked_by_user,
            likes_count,
            dislikes_count
        } = response.data;

        setComments(prev => updateCommentInTree(prev, commentId, comment => ({
            ...comment,
            is_liked_by_user,
            is_disliked_by_user,
            likes_count,
            dislikes_count,
        })));
    } catch (err) {
        console.error('Erreur vote:', err);
        if (err.response?.status === 401) {
            window.location.href = '/login';
        }
    }
};


// // Masquer un commentaire (admin only)
// const handleHideComment = async (commentId) => {
//     if (!confirm('Masquer ce commentaire ? Il ne sera plus visible publiquement.')) return;

//     try {
//         await axios.post(`/admin/comment-reports/hide/${commentId}`);

//         // Mettre à jour l'arbre : retirer le commentaire masqué
//         setComments(prev => removeCommentFromTree(prev, commentId));

//         toast.success('Commentaire masqué avec succès.');
//     } catch (err) {
//         toast.error(err.response?.data?.message || 'Erreur lors du masquage');
//     }
// };

// // Supprimer un commentaire (admin only)
// const handleAdminDelete = async (commentId) => {
//     if (!confirm('Supprimer définitivement ce commentaire ?')) return;

//     try {
//         await axios.delete(`/admin/comment-reports/delete/${commentId}`);

//         setComments(prev => removeCommentFromTree(prev, commentId));

//         toast.success('Commentaire supprimé avec succès.');
//     } catch (err) {
//         toast.error(err.response?.data?.message || 'Erreur lors de la suppression');
//     }
// };

const handleHideComment = async (reviewId) => {
    showConfirmToast(
        "Voulez-vous vraiment Masquer ce commentaire ?",
        "Il ne sera plus visible publiquement.",
        async () => {
            try {
                await axios.post(`/admin/reviews/${reviewId}/hide`);
                showSuccessToast('Commentaire masqué.');
                setComments(prev => removeCommentFromTree(prev, reviewId));
            } catch (err) {
                const msg = err.response?.data?.message || 'Erreur lors du masquage';
                showErrorToast(msg);
            }
        }
    );
};

const handleAdminDelete = async (reviewId) => {
    showConfirmToast(
        "Voulez-vous vraiment Supprimer définitivement ce commentaire ?",
        "Action irréversible.",
        async () => {
            try {
                await axios.delete(`/admin/reviews/${reviewId}/delete`);
                showSuccessToast('Commentaire supprimé.');
                setComments(prev => removeCommentFromTree(prev, reviewId));
            } catch (err) {
                const msg = err.response?.data?.message || 'Erreur lors de la suppression';
                showErrorToast(msg);
            }
        }
    );
};

// Fonction utilitaire pour retirer un commentaire de l'arbre
const removeCommentFromTree = (comments, commentId) => {
    return comments.reduce((acc, comment) => {
        if (comment.id === commentId) {
            // On retire le commentaire, mais on garde ses réponses (orphelines → promues)
            return [...acc, ...(comment.replies || [])];
        }
        if (comment.replies && comment.replies.length > 0) {
            return [...acc, {
                ...comment,
                replies: removeCommentFromTree(comment.replies, commentId)
            }];
        }
        return [...acc, comment];
    }, []);
};

    // Préparer les données initiales
    // const prepareInitialComments = (comments) => {
    //     return comments.map(comment => ({
    //         ...comment,
    //         replies: comment.replies || [],
    //         user: comment.user || {},
    //        is_liked_by_user: comment.is_liked_by_user || false,
    //     is_disliked_by_user: comment.is_disliked_by_user || false,
    //     likes_count: comment.likes_count || 0,
    //     dislikes_count: comment.dislikes_count || 0,  // ← Ajouté
    //     }));
    // };

    // const preparedComments = prepareInitialComments(comments);

   // Dans CommentsSection.jsx

// Au montage + quand currentUser change
    useEffect(() => {
        // 1. Récupération du commentaire en attente
        const pending = localStorage.getItem(storageKey);
        if (pending) {
            setNewComment(pending);
            // On ne supprime PAS encore → on le fera après envoi réussi
        }

        // 2. Focus automatique + sélection du texte après un léger délai
        const timer = setTimeout(() => {
            const textarea = document.querySelector('.comment-form textarea');
            if (textarea) {
                textarea.focus();
                textarea.setSelectionRange(0, textarea.value.length);
                // Scroll vers le formulaire (optionnel mais très utile)
                textarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }, 300);

        return () => clearTimeout(timer);
    }, [currentUser, productId]);


    return (
        <div className="comments-section">
{/* ToastContainer doit être ici, au plus haut niveau possible */}
        <ToastContainer 
            position="top-center"
            autoClose={5000}
            hideProgressBar={false}
            newestOnTop={false}
            closeOnClick
            rtl={false}
            pauseOnFocusLoss
            draggable
            pauseOnHover
            theme="light"
            stackSpacing={10}  
            toastClassName="border shadow-sm"       // Optionnel : espace entre les toasts empilés
            bodyClassName="text-center" // Optionnel : centre le texte à l'intérieur des toasts
        />

            {error && (
                <div className="alert alert-danger">
                    {error}
                </div>
            )}

           
            {/* Formulaire principal de commentaire - TOUJOURS AFFICHÉ SI currentUser */}
        {/* {currentUser ? (
            <div className="mb-4">
                <form onSubmit={handleAddComment} className="comment-form">
                    <div className="mb-3">
                        <textarea
                            value={newComment}
                            onChange={(e) => setNewComment(e.target.value)}
                            placeholder="Ajouter un commentaire..."
                            className="form-control"
                            rows="3"
                            disabled={loading}
                        />
                    </div>
                    <button 
                        type="submit" 
                        className="btn btn-primary"
                        disabled={loading || !newComment.trim()}
                    >
                        {loading ? 'Envoi...' : 'Envoyer'}
                    </button>
                </form>
            </div>
        ) : (
            <div className="alert alert-info mb-4">
                <a href="/login" className="fw-bold" style={{ textDecoration: 'none' }}>Connectez-vous</a> pour commenter.
            </div>
        )} */}
<div className="mb-4 comment-form-wrapper">
                <form onSubmit={handleAddComment} className="comment-form">
                    <div className="mb-3">
                        <textarea
                            value={newComment}
                            onChange={(e) => setNewComment(e.target.value)}
                            placeholder={currentUser ? "Ajouter un commentaire..." : "Écrivez votre commentaire... (connexion requise pour envoyer)"}
                            className="form-control"
                            rows="3"
                        />
                    </div>
                    <button
                        type="submit"
                        className="btn btn-primary"
                        disabled={!newComment.trim()}
                    >
                        {/* Envoyer */}
                        {loading ? 'Envoi...' : 'Envoyer'}
                    </button>
                </form>
            </div>

            {/* Liste des commentaires */}
           <CommentList
                comments={comments}
                onReply={(commentId) => setShowReplyFormFor(commentId)}
                onEdit={(comment) => {
                    setEditingId(comment.id);
                    setEditContent(comment.comment);
                }}
                onDelete={handleDeleteComment}
                onVote={handleVote}
                onReport={handleReport}
                productId={productId}
                currentUser={currentUser}
                showReplyFormFor={showReplyFormFor}
                onCancelReply={() => setShowReplyFormFor(null)}
                onAddReply={handleAddReply}
                editingId={editingId}
                editContent={editContent}
                onEditChange={setEditContent}
                onSaveEdit={handleEditComment}
                onCancelEdit={() => setEditingId(null)}
                onHide={handleHideComment}
                onAdminDelete={handleAdminDelete}
            />
            {/* Modal d'authentification */}
            <AuthRequiredModal
                isOpen={showAuthModal}
                onClose={() => setShowAuthModal(false)}
                message={authMessage}
            />
        </div>
    );
};

export default CommentsSection;
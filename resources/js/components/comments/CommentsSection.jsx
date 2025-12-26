// resources/js/components/comments/CommentsSection.jsx
import  { useState, useEffect } from 'react';
import CommentList from './CommentList';
import ReplyForm from './ReplyForm';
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

    // Configuration axios avec CSRF token
    useEffect(() => {
        axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }, []);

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
    const handleAddComment = async (e) => {
        e.preventDefault();
        if (!newComment.trim()) return;

        setLoading(true);
        setError(null);

        try {
            const response = await axios.post(`/products/${productId}/reviews`, {
                comment: newComment,
                parent_id: null
            });

            const newCommentData = {
                ...response.data.review,
                is_liked_by_user: false,
                is_disliked_by_user: false,
                likes_count: 0,
                dislikes_count: 0,
                replies: []
            };

            setComments(prev => [newCommentData, ...prev]);
            setNewComment('');

            // Mettre à jour le compteur de commentaires
            const countElement = document.querySelector('.comment-count');
            if (countElement) {
                const currentCount = parseInt(countElement.textContent) || 0;
                countElement.textContent = currentCount + 1;
            }

        } catch (err) {
            setError(err.response?.data?.message || 'Erreur lors de l\'ajout du commentaire');
            console.error('Erreur:', err);
        } finally {
            setLoading(false);
        }
    };

    // Ajouter une réponse à un commentaire
    const handleAddReply = async (parentId, content) => {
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

            // Mettre à jour le compteur
            const countElement = document.querySelector('.comment-count');
            if (countElement) {
                const currentCount = parseInt(countElement.textContent) || 0;
                countElement.textContent = currentCount + 1;
            }

        } catch (err) {
            console.error('Erreur lors de l\'ajout de la réponse:', err);
            setError('Erreur lors de l\'ajout de la réponse');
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
        toast.success('Commentaire modifié avec succès.');

    } catch (err) {
        console.error('Erreur lors de la modification:', err);
        const message = err.response?.data?.message || 'Erreur lors de la modification';
        toast.error(message);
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

                            toast.success('Commentaire supprimé avec succès.');

                        } catch (err) {
                            console.error('Erreur lors de la suppression:', err);
                            const message = err.response?.data?.message || 'Erreur lors de la suppression';
                            toast.error(message);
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
                            toast.success('Commentaire signalé avec succès. Merci !');
                        } catch (err) {
                            const msg = err.response?.data?.message || 'Erreur lors du signalement';
                            toast.error(msg);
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
            type: type // 'like' ou 'dislike'
        });

        setComments(prev => updateCommentInTree(prev, commentId, comment => ({
            ...comment,
            is_liked_by_user: response.data.liked,
            is_disliked_by_user: response.data.disliked,
            likes_count: response.data.likes_count,
            dislikes_count: response.data.dislikes_count,
        })));
    } catch (err) {
        console.error('Erreur vote:', err);
        if (err.response?.status === 401) {
            window.location.href = '/login';
        }
    }
};


// Masquer un commentaire (admin only)
const handleHideComment = async (commentId) => {
    if (!confirm('Masquer ce commentaire ? Il ne sera plus visible publiquement.')) return;

    try {
        await axios.post(`/admin/comment-reports/hide/${commentId}`);

        // Mettre à jour l'arbre : retirer le commentaire masqué
        setComments(prev => removeCommentFromTree(prev, commentId));

        toast.success('Commentaire masqué avec succès.');
    } catch (err) {
        toast.error(err.response?.data?.message || 'Erreur lors du masquage');
    }
};

// Supprimer un commentaire (admin only)
const handleAdminDelete = async (commentId) => {
    if (!confirm('Supprimer définitivement ce commentaire ?')) return;

    try {
        await axios.delete(`/admin/comment-reports/delete/${commentId}`);

        setComments(prev => removeCommentFromTree(prev, commentId));

        toast.success('Commentaire supprimé avec succès.');
    } catch (err) {
        toast.error(err.response?.data?.message || 'Erreur lors de la suppression');
    }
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
            stackSpacing={10}         // Optionnel : espace entre les toasts empilés
            bodyClassName="text-center" // Optionnel : centre le texte à l'intérieur des toasts
        />

            {error && (
                <div className="alert alert-danger">
                    {error}
                </div>
            )}

           
            {/* Formulaire principal de commentaire - TOUJOURS AFFICHÉ SI currentUser */}
        {currentUser ? (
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
        )}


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
                onReport={handleReport}  // ← AJOUTE ÇA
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
        </div>
    );
};

export default CommentsSection;
// resources/js/components/comments/CommentItem.jsx
import { useState } from 'react';
import ReplyForm from './ReplyForm';
import CommentList from './CommentList';

const CommentItem = ({
    comment,
    depth,
    onReply,
    onEdit,
    onDelete,
    onVote,
    onReport,
    productId,
    currentUser,
    showReplyFormFor,
    onCancelReply,
    onAddReply,
    editingId,
    editContent,
    onEditChange,
    onSaveEdit,
    onCancelEdit,
    onHide,
    onAdminDelete,
    maxDepth
}) => {
    const [isExpanded, setIsExpanded] = useState(true);
    const canReply = depth < maxDepth;
    const isOwner = currentUser && currentUser.id === comment.user_id;
    const isEditing = editingId === comment.id;

    // const formatDate = (dateString) => {
    //     const date = new Date(dateString);
    //     return new Intl.DateTimeFormat('fr-FR', {
    //         day: 'numeric',
    //         month: 'long',
    //         year: 'numeric',
    //         hour: '2-digit',
    //         minute: '2-digit'
    //     }).format(date);
    // };

    const formatDate = (dateString) => {
    const date = new Date(dateString);
    const now = new Date();
    const diffInSeconds = Math.floor((now - date) / 1000);

    if (diffInSeconds < 30) {
        return "il y a 0 seconde";
    }
    if (diffInSeconds < 90) {
        return "il y a quelques secondes";
    }
    if (diffInSeconds < 3600) {
        const minutes = Math.floor(diffInSeconds / 60);
        return `il y a ${minutes} minute${minutes > 1 ? 's' : ''}`;
    }
    if (diffInSeconds < 86400) {
        const hours = Math.floor(diffInSeconds / 3600);
        return `il y a ${hours}h`;
    }
    if (diffInSeconds < 604800) { // 7 jours
        const days = Math.floor(diffInSeconds / 86400);
        return `il y a ${days} jour${days > 1 ? 's' : ''}`;
    }
    if (diffInSeconds < 2592000) { // ~30 jours
        const weeks = Math.floor(diffInSeconds / 604800);
        return `il y a ${weeks} semaine${weeks > 1 ? 's' : ''}`;
    }
    if (diffInSeconds < 31536000) { // 365 jours
        const months = Math.floor(diffInSeconds / 2592000);
        return `il y a ${months} mois`;
    }

    const years = Math.floor(diffInSeconds / 31536000);
    return `il y a ${years} an${years > 1 ? 's' : ''}`;
};

    return (
        <div className={`comment-item py-3 ${depth > 0 ? 'nested ps-5 border-start border-2 border-secondary' : ''}`}>
            {/* Ligne principale : Avatar + Tout le reste aligné à droite */}
            <div className="d-flex gap-3">
                {/* Avatar */}
                <div className="flex-shrink-0">
                    <img
                        src={comment.user.avatar_url || '/images/default-avatar.png'}
                        alt={comment.user.name || 'Utilisateur'}
                        className="rounded-circle"
                        width="40"
                        height="40"
                        style={{ objectFit: 'cover' }}
                        onError={(e) => {
                            e.target.onerror = null;
                            e.target.src = '/images/default-avatar.png';
                        }}
                    />
                </div>

                {/* Bloc principal : Nom, date, contenu, actions */}
                <div className="flex-grow-1 min-width-0"> {/* min-width-0 pour éviter overflow */}

                    {/* Nom + Date + Menu trois points */}
       <div className="d-flex justify-content-between align-items-center mb-1">
       <div>
        <strong className="text-dark me-2">{comment.user.name || 'Utilisateur'}</strong>
        {/* Badge Admin si l'utilisateur est admin */}
        {/* {(comment.is_admin_reply || (comment.user.role && (comment.user.role === 'admin' || comment.user.role  === 'super_admin'))
    )&& (
        <span className="badge bg-danger">Auteur(e)</span>
    )} */}
    {comment.user?.id === comment.product_owner_id && (
    <span className="badge bg-danger">Auteur(e)</span>
)}
        <small className="text-muted">{formatDate(comment.created_at)}</small>
      </div>

    {/* Menu trois points */}
    <div className="dropdown">
        <button
            className="btn btn-sm text-muted p-1"
            type="button"
            data-bs-toggle="dropdown"
        >
            <i className="bi bi-three-dots-vertical"></i>
        </button>
        <ul className="dropdown-menu dropdown-menu-end">
            {/* Si c'est son propre commentaire → Modifier / Supprimer */}
            {isOwner ? (
                <>
                    <li>
                        <button className="dropdown-item" onClick={() => onEdit(comment)}>
                            <i className="bi bi-pencil me-2"></i>Modifier
                        </button>
                    </li>
                    {/* <li>
                        <button className="dropdown-item text-danger" onClick={() => onDelete(comment.id)}>
                            <i className="bi bi-trash me-2"></i>Supprimer
                        </button>
                    </li> */}
                     <li>
        <button
            className="dropdown-item text-danger"
            disabled={comment.replies?.length > 0}
            title={
                comment.replies?.length > 0
                    ? "Impossible de supprimer un commentaire ayant des réponses"
                    : "Supprimer"
            }
            onClick={() => {
                if (comment.replies?.length === 0) {
                    onDelete(comment.id);
                }
            }}
        >
            <i className="bi bi-trash me-2"></i>Supprimer
        </button>
    </li>
                </>
            ) : currentUser ? (
                /* Sinon → Signaler */
                <li>
                    <button 
                        className="dropdown-item text-black" 
                        onClick={() => onReport(comment.id)}
                    >
                        <i className="bi bi-flag me-2 "></i>Signaler
                    </button>
                </li>
            ) : (
            /* Toujours afficher "Signaler", même si pas connecté */
            <li>
                <button
                    className="dropdown-item text-black"
                    onClick={() => {
                        if (currentUser) {
                            // Utilisateur connecté → ouvre le toast de signalement
                            onReport(comment.id);
                        } else {
                            // Pas connecté → redirige vers login
                            window.location.href = '/login';
                        }
                    }}
                >
                    <i className="bi bi-flag me-2"></i>Signaler
                </button>
            </li>
        )}
        {/* Actions admin : Masquer / Supprimer (visible seulement pour admin/superadmin) */}
{/* {currentUser && (currentUser.role === 'admin' || currentUser.role === 'super_admin') && (
    <>
        <li><hr className="dropdown-divider" /></li>
        <li>
            <button 
                className="dropdown-item text-warning" 
                onClick={() => onHide(comment.id)}
            >
                <i className="bi bi-eye-slash me-2"></i>Masquer
            </button>
        </li>
        <li>
            <button 
                className="dropdown-item text-danger" 
                onClick={() => onAdminDelete(comment.id)}
            >
                <i className="bi bi-trash me-2"></i>Supprimer
            </button>
        </li>
    </>
)} */}
{comment.can_admin_moderate && (
    <>
        <li><hr className="dropdown-divider" /></li>
        <li>
            <button 
                className="dropdown-item text-warning" 
                onClick={() => onHide(comment.id)}
            >
                <i className="bi bi-eye-slash me-2"></i>
                Masquer
            </button>
        </li>
        <li>
            <button 
                className="dropdown-item text-danger" 
                onClick={() => onAdminDelete(comment.id)}
            >
                <i className="bi bi-trash me-2"></i>
                Supprimer
            </button>
        </li>
    </>
)}
        </ul>
    </div>
</div>
                   
                    {/* Contenu du commentaire */}
                    {isEditing ? (
                        <div className="mb-2">
                            <textarea
                                value={editContent}
                                onChange={(e) => onEditChange(e.target.value)}
                                className="form-control form-control-sm"
                                rows="3"
                            />
                            <div className="mt-2 d-flex gap-2">
                                
                                <button className="btn btn-sm btn-secondary" onClick={onCancelEdit}>
                                    Annuler
                                </button>

                                <button className="btn btn-sm btn-primary" onClick={() => onSaveEdit(comment.id, editContent)}>
                                    Enregistrer
                                </button>
                            </div>
                        </div>
                    ) : (
                        <p className="mb-2 text-dark" style={{ wordBreak: 'break-word' }}>
                            {comment.comment}
                        </p>
                    )}

                    {/* Actions : tout sur une seule ligne, juste sous le texte */}
                    <div className="d-flex align-items-center gap-4 flex-wrap">
                        {/* Répondre */}
                        {canReply && currentUser && (
                            <button
                                className="text-secondary fw-medium p-0 border-0 bg-transparent"
                                style={{ fontSize: '0.9rem' }}
                                onClick={() => onReply(comment.id)}
                            >
                                <i className="bi bi-reply me-1"></i>Répondre
                            </button>
                        )}

                       {/* Like */}
             <button
    className={`p-0 border-0 bg-transparent ${comment.is_liked_by_user ? 'text-primary' : 'text-muted'}`}
    style={{ fontSize: '0.9rem' }}
    onClick={() => onVote(comment.id, 'like')}
    title={comment.is_liked_by_user ? "Retirer le like" : "J'aime"}
>
    <i className={`bi ${comment.is_liked_by_user ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up'} me-1`}></i>
    {comment.likes_count > 0 && <span>{comment.likes_count}</span>}
</button>

{/* Dislike */}
<button
    className={`p-0 border-0 bg-transparent ${comment.is_disliked_by_user ? 'text-danger' : 'text-muted'}`}
    style={{ fontSize: '0.9rem' }}
    onClick={() => onVote(comment.id, 'dislike')}
    title={comment.is_disliked_by_user ? "Retirer le dislike" : "Je n'aime pas"}
>
    <i className={`bi ${comment.is_disliked_by_user ? 'bi-hand-thumbs-down-fill' : 'bi-hand-thumbs-down'} me-1`}></i>
    {comment.dislikes_count > 0 && <span>{comment.dislikes_count}</span>}
</button>

                        {/* Chevron réponses */}
                        {comment.replies && comment.replies.length > 0 && (
                            <button
                                className="ms-auto p-0 border-0 bg-transparent text-muted"
                                style={{ fontSize: '0.9rem' }}
                                onClick={() => setIsExpanded(!isExpanded)}
                            >
                                <i className={`bi ${isExpanded ? 'bi-chevron-up' : 'bi-chevron-down'} me-1`}></i>
                                {comment.replies.length} réponse{comment.replies.length > 1 ? 's' : ''}
                            </button>
                        )}
                    </div>
                </div>
            </div>

            {/* Formulaire de réponse */}
            {showReplyFormFor === comment.id && canReply && currentUser && (
                <div className="mt-3 ms-5"> {/* aligné avec le texte, pas avec l'avatar */}
                    <ReplyForm
                        parentId={comment.id}
                        onSubmit={onAddReply}
                        onCancel={onCancelReply}
                    />
                </div>
            )}

            {/* Réponses imbriquées */}
            {comment.replies && comment.replies.length > 0 && isExpanded && (
                <div className="mt-3">
                    <CommentList
                        comments={comment.replies}
                        onReply={onReply}
                        onEdit={onEdit}
                        onDelete={onDelete}
                        onVote={onVote}
                        onReport={onReport}
                        productId={productId}
                        currentUser={currentUser}
                        showReplyFormFor={showReplyFormFor}
                        onCancelReply={onCancelReply}
                        onAddReply={onAddReply}
                        editingId={editingId}
                        editContent={editContent}
                        onEditChange={onEditChange}
                        onSaveEdit={onSaveEdit}
                        onCancelEdit={onCancelEdit}
                         onHide={onHide}
                         onAdminDelete={onAdminDelete}
                        depth={depth + 1}
                    />
                </div>
            )}
        </div>
    );
};

export default CommentItem;
// resources/js/components/comments/CommentList.jsx
import React from 'react';
import CommentItem from './CommentItem';
const CommentList = ({ 
    comments, 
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
    depth = 0
}) => {
    const maxDepth = 5;

    if (comments.length === 0) {
        return (
            <div className="text-center py-4 text-muted">
                Aucun commentaire pour le moment. Soyez le premier à commenter !
            </div>
        );
    }

    return (
        <div className={`comment-list ${depth > 0 ? 'nested' : ''}`}>
            {comments.map(comment => (
                <CommentItem
                    key={comment.id}
                    // key={`${comment.id}-${comment.likes_count}-${comment.dislikes_count}`}
                    comment={comment}
                    depth={depth}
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
                    maxDepth={maxDepth}
                />
            ))}
        </div>
    );
};

export default CommentList;
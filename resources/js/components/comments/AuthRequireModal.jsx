// resources/js/components/AuthRequiredModal.jsx
import { useEffect } from 'react';

const AuthRequiredModal = ({ isOpen, onClose, message = "Connectez-vous pour ajouter un commentaire" }) => {
    if (!isOpen) return null;

    // On prend l'URL SANS le hash pour Laravel
    const baseUrl = window.location.origin + window.location.pathname + window.location.search;
    
    // On prépare l'URL de retour SANS hash (Laravel la comprendra)
    const loginUrl = `/login?return_url=${encodeURIComponent(baseUrl)}`;
    const registerUrl = `/register?return_url=${encodeURIComponent(baseUrl)}`;

    return (
        <div
            className="modal fade show"
            style={{ display: 'block', backgroundColor: 'rgba(0,0,0,0.65)' }}
            tabIndex="-1"
            role="dialog"
        >
            <div className="modal-dialog modal-dialog-centered modal-sm"> {/* ← modal-sm pour réduire la largeur */}
                <div className="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
                    <div className="modal-header bg-primary text-white border-0 py-3">
                        <h5 className="modal-title fw-bold fs-5">Action requise</h5>
                        <button
                            type="button"
                            className="btn-close btn-close-white"
                            onClick={onClose}
                            aria-label="Fermer"
                        ></button>
                    </div>

                    <div className="modal-body text-center py-4 px-4">
                        {/* <i className="bi bi-shield-lock-fill display-4 text-primary mb-3 d-block"></i>*/}

                         <p className="mb-4 fw-medium">{message}</p> 

                        <a
                            href={loginUrl}
                            className="btn btn-primary btn-lg w-100 mb-3 rounded-pill shadow-sm"
                        >
                            Se connecter
                        </a>

                        {/* <p className="text-muted small mb-0">
                            Pas encore de compte ?{' '}
                            <a
                                href={registerUrl}
                                className="text-primary fw-medium"
                                style={{ textDecoration: 'none' }}
                            >
                                S'inscrire
                            </a>
                        </p> */}
                    </div>
                </div>
            </div>
        </div>
    );
};

export default AuthRequiredModal;
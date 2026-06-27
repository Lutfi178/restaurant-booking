<footer class="footer mt-5">
    <div class="container">
        <div class="footer-content">
            <h3 class="mb-3">RESTAURANT DAPUR RASA</h3>
            <div class="contact-info">
                <p><i class="fas fa-map-marker-alt me-2"></i>Jl. Dr. Rajiman No. 123, Laweyan, Surakarta</p>
                <p><i class="fas fa-phone me-2"></i>087 817 067 933</p>
            </div>
            <div class="social-links mt-3">
                <a href="#" class="social-link" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-link" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-link" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
            <p class="copyright mt-3">© 2026 Restaurant Dapur Rasa. All rights reserved</p>
        </div>
    </div>
</footer>

<style>
:root {
    --primary: #0F172A;
    --gold: #D4AF37;
}

.footer {
    background: var(--primary);
    padding: 2rem 0;
}

.footer-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.footer-content h3 {
    color: var(--gold);
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.contact-info {
    margin-bottom: 1rem;
}

.contact-info p {
    color: rgba(255,255,255,0.7);
    font-size: 0.95rem;
    margin-bottom: 0.5rem;
}

.footer-content i {
    color: var(--gold);
}

.social-links {
    display: flex;
    gap: 1.2rem;
    margin: 1rem 0;
}

.social-link {
    color: var(--gold);
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1.5px solid var(--gold);
    border-radius: 50%;
    transition: all 0.3s ease;
    text-decoration: none;
}

.social-link:hover {
    background: var(--gold);
    color: var(--primary);
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(200, 169, 81, 0.3);
}

.social-link i {
    font-size: 1.1rem;
}

.copyright {
    color: rgba(255,255,255,0.5);
    font-size: 0.85rem;
    margin-top: 1rem;
}

@media (max-width: 768px) {
    .footer {
        padding: 1.5rem 0;
    }

    .footer-content h3 {
        font-size: 1.2rem;
    }

    .contact-info p {
        font-size: 0.9rem;
    }

    .social-link {
        width: 35px;
        height: 35px;
    }
}
</style>
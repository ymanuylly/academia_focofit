<footer>
    <div class="footer-container">

        <div class="footer-section">
            <h2>FocoFit</h2>
            <p>Transforme seu corpo e sua mente. Venha treinar com a gente!</p>
        </div>

        <div class="footer-section">
            <h3>Contato</h3>
            <p>Email: contato@focofit.com</p>
            <p>Telefone: (34) 99999-9999</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2026 FocoFit Academia - Todos os direitos reservados</p>
    </div>
</footer>

<style>
footer {
    background-color: #000;
    color: #fff;
    margin-top: 50px;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    padding: 40px;
    flex-wrap: wrap;
}

.footer-section {
    max-width: 300px;
}

.footer-section h2,
.footer-section h3 {
    color: #50dff8;
}

.footer-section a {
    display: block;
    text-decoration: none;
    color: #fff;
    margin: 5px 0;
    transition: 0.3s;
}

.footer-section a:hover {
    color: #4fe5ff;
}

.footer-bottom {
    text-align: center;
    padding: 15px;
    border-top: 1px solid #333;
    font-size: 0.9rem;
}

/* Responsivo */
@media (max-width: 768px) {
    .footer-container {
        flex-direction: column;
        gap: 20px;
    }
}
</style>
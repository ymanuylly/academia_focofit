<section class="menu-acoes">
   

    <div class="acoes-container">
        <a href="#" class="acao">Aula Experimental</a>
        <a href="cadastrartreinos.php" class="acao">Treinos</a>
        <a href="#" class="acao">Pagamentos</a>
        <a href="#" class="acao">Área do Aluno</a>
    </div>
</section>

<style>
.menu-acoes {
    text-align: center;
    padding: 50px 20px;
    background-color: #111;
}

.menu-acoes h2 {
    margin-bottom: 30px;
    font-size: 2rem;
}

.acoes-container {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.acao {
    padding: 20px 30px;
    background: linear-gradient(135deg, #69e8ff, #40bdee);
    color: #fff;
    text-decoration: none;
    border-radius: 10px;
    font-size: 1.1rem;
    transition: 0.3s;
    min-width: 180px;
}

.acao:hover {
    transform: scale(1.05);
    background: linear-gradient(135deg, #41d9ff, #2eb1ee);
}
</style>
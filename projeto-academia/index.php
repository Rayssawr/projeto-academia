<header class="topo">
    <a href="index.php" class="logo-vice">
        <span class="logo-sub">VICE</span>
        <span class="logo-main">FIT</span>
    </a>

    <nav class="menu">
        <a href="index.php">Início</a>
        <a href="cadastro.php">Cadastrar</a>
        <a href="listar.php">Alunos</a>
        <button type="button" id="btn-tema" class="btn-tema">Modo Claro</button>
    </nav>
</header>

<main class="container">
    <section class="caixa hero">
        <div>
            <h1>Vice Fit — Treino, Foco e Evolução</h1>
            <p>Sistema de cadastro de alunos, planos e objetivos da academia.</p>
        </div>
        <div>
            <p><strong>Lúcia</strong> — Resistência, pernas e definição</p>
            <p><strong>Jason</strong> — Força e condicionamento</p>
        </div>
    </section>

    <section class="caixa">
        <h2>Galeria de Treinos</h2>
        <div class="grid-galeria">
            <figure class="card-foto">
                <img src="imagens/luciapeso.jpg" alt="Treino de força da Lúcia">
                <figcaption>Força e controle</figcaption>
            </figure>
            <figure class="card-foto">
                <img src="imagens/agachalu.jpg" alt="Agachamento no treino">
                <figcaption>Inferiores e glúteos</figcaption>
            </figure>
            <figure class="card-foto">
                <img src="imagens/biovice.jpg" alt="Treino de braços e pegada">
                <figcaption>Braços e resistência</figcaption>
            </figure>
            <figure class="card-foto">
                <img src="imagens/lucibrac.jpg" alt="Exercício de membros superiores">
                <figcaption>Upper body foco</figcaption>
            </figure>
            <figure class="card-foto">
                <img src="imagens/abaiscopeso.jpg" alt="Execução de movimento com carga">
                <figcaption>Técnica e postura</figcaption>
            </figure>
            <figure class="card-foto">
                <img src="imagens/luciacen.jpg" alt="Sequência de treino na academia">
                <figcaption>Ritmo constante</figcaption>
            </figure>
            <figure class="card-foto">
                <img src="imagens/luciaset.jpg" alt="Série de condicionamento">
                <figcaption>Série principal</figcaption>
            </figure>
            <figure class="card-foto">
                <img src="imagens/lulev.jpg" alt="Aquecimento e mobilidade">
                <figcaption>Aquecimento e base</figcaption>
            </figure>
        </div>
    </section>

    <section class="grid-inferior">
        <div class="caixa">
            <h2>Novidades da Academia</h2>
            <article class="noticia">
                <h3>Novos planos de acompanhamento</h3>
                <p>Alunos cadastrados já podem organizar objetivos, cargas e acompanhamento direto pelo sistema.</p>
            </article>
            <article class="noticia">
                <h3>Blocos de treino foco inferiores e cardio</h3>
                <p>Rotinas pensadas para evolução gradual, constância e condicionamento físico.</p>
            </article>
        </div>

        <div class="caixa">
            <h2>Login</h2>
            <form action="login.php" method="POST" class="form-login">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="admin@vicefit.com" required>

                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="••••••••" required>

                <button type="submit" class="btn-entrar">Entrar</button>
            </form>
        </div>
    </section>
</main>

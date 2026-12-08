<section class="pagina-interna pagina-sobre" aria-labelledby="titulo-pagina">
    <span class="etiqueta">SOBRE O SITE</span>
    <h1 id="titulo-pagina"><?= htmlspecialchars($pagina['titulo'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="introducao">Este site reúne minha apresentação, meus conhecimentos e alguns projetos. Ele foi construído com PHP e segue uma organização inspirada no padrão MVC.</p>

    <div class="painel">
        <h2>Como o site funciona?</h2>
        <p>Quando você escolhe uma página no menu, o endereço envia essa informação para o arquivo principal. A partir daí, cada parte do projeto tem uma responsabilidade:</p>

        <div class="grade grade-arquitetura">
            <article class="cartao cartao-arquitetura">
                <span class="numero">01</span>
                <h3>Model</h3>
                <p>Guarda e fornece os dados das páginas, como títulos e descrições.</p>
            </article>
            <article class="cartao cartao-arquitetura">
                <span class="numero">02</span>
                <h3>View</h3>
                <p>Cuida da apresentação: estrutura HTML, conteúdo, estilos, cabeçalho e rodapé.</p>
            </article>
            <article class="cartao cartao-arquitetura">
                <span class="numero">03</span>
                <h3>Controller</h3>
                <p>Recebe a página solicitada, consulta o Model e direciona para a View correspondente.</p>
            </article>
        </div>

        <h2 class="subtitulo-painel">O que acontece ao navegar?</h2>
        <ol class="passos">
            <li>O navegador acessa o arquivo <code>index.php</code> com a página escolhida.</li>
            <li>O Controller recebe essa informação e solicita os dados ao Model.</li>
            <li>O layout carrega o conteúdo da página e reaproveita o mesmo cabeçalho e rodapé.</li>
        </ol>
        <p class="nota">A página inicial apresenta meu perfil e os jogos. Os projetos são arquivos próprios dentro da pasta <code>public/projetos</code>, abertos pelos cards da seção de projetos.</p>
    </div>
</section>

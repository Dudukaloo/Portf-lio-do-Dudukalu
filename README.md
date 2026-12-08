# Portfólio do Dudukalu

Este é meu portfólio pessoal, desenvolvido para reunir um pouco sobre mim, meus conhecimentos e alguns dos projetos que já criei durante meus estudos na área de tecnologia.

Sou estudante do Ensino Médio no Senac e estou desenvolvendo minhas habilidades em programação, principalmente com HTML, CSS, JavaScript e PHP. A ideia deste site é apresentar meu trabalho e mostrar um pouco da minha evolução como desenvolvedor.

## Sobre o site

O portfólio foi organizado em algumas páginas:

- **Início:** apresentação pessoal, tecnologias que estudo e links para minhas redes.
- **Projetos:** área com cards que levam a três jogos desenvolvidos por mim: Quebra-Blocos, Snake SENAC e Shooter Defender.
- **Sobre:** informações sobre o projeto e sua organização utilizando PHP e o padrão MVC.
- **Contato:** página com informações de contato para demonstração.

## Tecnologias utilizadas

- HTML para estruturar as páginas.
- CSS para criar o layout e a identidade visual.
- JavaScript para as interações e funcionalidades dos jogos.
- PHP para organizar as páginas e controlar a navegação do site.

## Como executar o projeto

Para visualizar o portfólio no computador, é necessário ter o PHP instalado.

1. Baixe ou clone este repositório.
2. Abra a pasta do projeto no VS Code.
3. Abra o terminal na pasta principal, onde está o `index.php`.
4. Execute o comando:

```bash
php -S localhost:8000
```

5. Abra o navegador e acesse:

`http://localhost:8000`

**Importante:** o `index.php` precisa ser executado por um servidor PHP. Abrir o arquivo diretamente pelo navegador não funciona corretamente.

## Organização dos arquivos

O projeto utiliza o padrão MVC (Model, View e Controller), que ajuda a separar as responsabilidades e organizar melhor o código.

```text
portfolio-dudukalu/
│
├── controllers/
│   └── SiteController.php
│
├── models/
│   └── Pagina.php
│
├── views/
│   ├── partials/
│   └── paginas/
│
├── public/
│   ├── css/
│   ├── img/
│   └── projetos/
│
├── index.php
└── README.md
```

Cada pasta possui uma função:

- **controllers:** controla a navegação e decide qual página será exibida.
- **models:** armazena os dados utilizados pelas páginas.
- **views:** contém o conteúdo visual do site, incluindo cabeçalho, rodapé e páginas.
- **public:** reúne os arquivos de estilo, imagens e jogos.
- **index.php:** recebe a solicitação do navegador e inicia o funcionamento do site.

A pasta `public/projetos/base-game/` contém arquivos-base de loop de jogo utilizados como material de apoio no desenvolvimento. Ela não representa um jogo separado na página de projetos.

## Observações

Os dados de contato apresentados no site são fictícios e servem apenas para demonstrar a página.

Este projeto faz parte do meu aprendizado em desenvolvimento web e poderá receber novas funcionalidades, melhorias visuais e outros projetos conforme eu adquirir mais experiência.

# Portfólio do Dudukalu

Portfólio pessoal de Eduardo Ferlauto Luedke, estudante do Ensino Médio no Senac e desenvolvedor júnior de HTML, CSS e JavaScript.

## O que o site apresenta

- Apresentação pessoal, foto e tecnologias estudadas.
- Links para GitHub e Instagram.
- Cards clicáveis para três jogos: Quebra-Blocos, Snake SENAC e Shooter Defender.
- Página Sobre explicando a organização do projeto com PHP no padrão MVC.
- Página Contato com e-mail e número de telefone fictício.

## Como executar localmente

O projeto utiliza PHP. Extraia a pasta `website-mvc` e execute um servidor PHP local a partir dela. Com o PHP instalado, abra o terminal nessa pasta e rode:

```bash
php -S localhost:8000
```

Depois, acesse `http://localhost:8000` no navegador.

> Não abra o `index.php` diretamente como arquivo: é necessário usar um servidor com PHP para processar as páginas.

## Estrutura principal

- `index.php`: ponto de entrada do site.
- `controllers/`: recebe a página solicitada e seleciona a View.
- `models/`: contém os dados e as descrições das páginas.
- `views/`: contém o layout, o cabeçalho, o rodapé e o conteúdo de cada página.
- `public/css/`: folha de estilos do portfólio.
- `public/img/`: foto do perfil.
- `public/projetos/`: arquivos dos jogos que são abertos pelos cards.

A pasta `public/projetos/base-game/` preserva os arquivos-base de loop de jogo fornecidos no ZIP original. Ela é um material de apoio, não um jogo separado na vitrine.

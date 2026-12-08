<?php
// MODEL: disponibiliza os dados das páginas do portfólio.
class Pagina
{
    public function buscar(string $slug): ?array
    {
        $paginas = [
            'inicio' => [
                'slug' => 'inicio',
                'titulo' => 'Eduardo Ferlauto Luedke',
                'descricao' => 'Portfólio de Eduardo Ferlauto Luedke, estudante do Ensino Médio no Senac e desenvolvedor júnior de HTML, CSS e JavaScript.'
            ],
            'sobre' => [
                'slug' => 'sobre',
                'titulo' => 'Sobre o portfólio',
                'descricao' => 'Conheça como este portfólio foi organizado e como as partes do padrão MVC trabalham juntas.'
            ],
            'contato' => [
                'slug' => 'contato',
                'titulo' => 'Contato',
                'descricao' => 'Entre em contato e acompanhe meus projetos e atualizações.'
            ]
        ];

        return $paginas[$slug] ?? null;
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
   public function home()
{
   
    $featured = [
        [
            'id' => 1,
            'title' => 'Benvenuti nel mio Blog!',
            'excerpt' => 'Un piccolo spazio dove condividere pensieri, codice e curiosità sul mondo web.',
            'image' => 'https://thumbs.dreamstime.com/b/uomo-che-lavora-al-computer-portatile-nel-paese-94502359.jpg',
        ],
        [
            'id' => 2,
            'title' => 'Laravel: semplice, potente, elegante',
            'excerpt' => 'Scopri perché Laravel è il framework preferito da migliaia di sviluppatori PHP.',
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTefatCDwksHb1Modv-uiiybYns3aQWcs-Nzg&s',
        ],
        [
            'id' => 3,
            'title' => 'Come separare logica e viste nel tuo progetto',
            'excerpt' => 'Impariamo a mantenere il codice pulito con il pattern MVC e i controller di Laravel.',
            'image' => 'https://www.futurimagazine.it/wp-content/uploads/2022/02/logica-machine-learning-1200x780.jpg',
        ],
    ];

    return view('home', compact('featured'));
}


    public function index()
    {
        $articles = [
            [
                'id' => 1,
                'title' => 'Benvenuti nel mio Blog!',
                'content' => 'Questo è il primo articolo del nostro piccolo blog realizzato in Laravel. Nessun database, solo logica e viste!',
                'image' => 'https://source.unsplash.com/400x200/?welcome,blog&sig=1',
            ],
            [
                'id' => 2,
                'title' => 'Laravel semplifica la vita agli sviluppatori',
                'content' => 'Laravel è un framework PHP moderno e potente che ti permette di creare applicazioni web pulite e organizzate.',
                'image' => 'https://source.unsplash.com/400x200/?code,developer,php&sig=2',
            ],
            [
                'id' => 3,
                'title' => 'Come funziona MVC in Laravel',
                'content' => 'Con MVC possiamo separare la logica (Controller) dalla visualizzazione (View). È ciò che stiamo facendo in questo progetto!',
                'image' => 'https://source.unsplash.com/400x200/?mvc,diagram,framework&sig=3',
            ],
            [
                'id' => 4,
                'title' => 'Bootstrap e Blade: il duo perfetto',
                'content' => 'Con Bootstrap possiamo rendere le viste Blade più moderne e responsive, senza troppa fatica!',
                'image' => 'https://source.unsplash.com/400x200/?bootstrap,ui,design&sig=4',
            ],
            [
                'id' => 5,
                'title' => 'Un piccolo grande blog',
                'content' => 'Abbiamo creato un mini blog completo in Laravel. Ottimo per imparare routing, controller e viste.',
                'image' => 'https://source.unsplash.com/400x200/?blog,writing,notebook&sig=5',
            ],
        ];

        return view('articles.index', compact('articles'));
    }

    public function show($id)
    {
        $articles = [
            1 => [
                'title' => 'Benvenuti nel mio Blog!',
                'content' => 'Questo è il primo articolo del nostro piccolo blog realizzato in Laravel. Nessun database, solo logica e viste!',
                'image' => 'https://source.unsplash.com/800x400/?welcome,blog&sig=1',
            ],
            2 => [
                'title' => 'Laravel semplifica la vita agli sviluppatori',
                'content' => 'Laravel è un framework PHP moderno e potente che ti permette di creare applicazioni web pulite e organizzate.',
                'image' => 'https://source.unsplash.com/800x400/?code,developer,php&sig=2',
            ],
            3 => [
                'title' => 'Come funziona MVC in Laravel',
                'content' => 'Con MVC possiamo separare la logica (Controller) dalla visualizzazione (View). È ciò che stiamo facendo in questo progetto!',
                'image' => 'https://source.unsplash.com/800x400/?mvc,diagram,framework&sig=3',
            ],
            4 => [
                'title' => 'Bootstrap e Blade: il duo perfetto',
                'content' => 'Con Bootstrap possiamo rendere le viste Blade più moderne e responsive, senza troppa fatica!',
                'image' => 'https://source.unsplash.com/800x400/?bootstrap,ui,design&sig=4',
            ],
            5 => [
                'title' => 'Un piccolo grande blog',
                'content' => 'Abbiamo creato un mini blog completo in Laravel. Ottimo per imparare routing, controller e viste.',
                'image' => 'https://source.unsplash.com/800x400/?blog,writing,notebook&sig=5',
            ],
        ];

        abort_if(!isset($articles[$id]), 404);

        $article = $articles[$id];

        return view('articles.show', compact('article'));
    }
}

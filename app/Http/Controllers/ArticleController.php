<?php

namespace App\Http\Controllers;


use App\Models\Article;

use Illuminate\Http\Request;



class ArticleController extends Controller
{


    public function index(Request $request)
    {


        $query = Article::query();




        if($request->search){


            $query->where(function($q) use ($request){


                $q->where(
                    'title',
                    'like',
                    '%'.$request->search.'%'
                )


                ->orWhere(
                    'content',
                    'like',
                    '%'.$request->search.'%'
                );


            });


        }






        if($request->category){


            $query->where(
                'category',
                $request->category
            );


        }






        $articles = $query

            ->latest()

            ->paginate(9)

            ->withQueryString();






        $categories = [

            'Akademik',

            'Ekonomi',

            'Lingkungan'

        ];





        return view(
            'article.index',
            compact(
                'articles',
                'categories'
            )
        );


    }







    public function show($id)
    {


        $article = Article::findOrFail($id);




        $related = Article::where(
                'category',
                $article->category
            )

            ->where(
                'id',
                '!=',
                $article->id
            )

            ->latest()

            ->limit(3)

            ->get();






        return view(
            'article.show',
            compact(
                'article',
                'related'
            )
        );


    }



}
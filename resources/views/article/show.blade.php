@extends('layouts.dashboard')


@section('content')


<div class="article-detail">



    <div class="article-detail-card">



        <div class="article-detail-category">

            {{ $article->category }}

        </div>




        <h1>

            {{ $article->title }}

        </h1>





        <div class="article-detail-meta">


            <span>

                <i class="bi bi-person"></i>

                {{ $article->author }}

            </span>



            <span>

                <i class="bi bi-calendar"></i>

                {{ $article->created_at->format('d M Y') }}

            </span>




            <span>

                <i class="bi bi-clock"></i>

                {{ $article->read_time }}

            </span>



        </div>







        <div class="article-content">


            {!! nl2br(e($article->content)) !!}


        </div>





    </div>







    @if($related->count() > 0)



    <div class="related-section">


        <h2>

            Artikel Terkait

        </h2>





        <div class="related-grid">



            @foreach($related as $item)



            <a

                href="{{ route('article.show',$item->id) }}"

                class="related-card"

            >



                <span>

                    {{ $item->category }}

                </span>



                <h3>

                    {{ $item->title }}

                </h3>



                <p>

                    {{ $item->excerpt }}

                </p>



            </a>



            @endforeach



        </div>



    </div>



    @endif





</div>



@endsection
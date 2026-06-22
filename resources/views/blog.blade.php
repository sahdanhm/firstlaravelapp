<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <article>
        @foreach ($posts as $post)
       
            <div class="container mt-10 w-2/3">
                <a href="/blog/{{ $post['slug'] }}" class="hover:underline">
                    <h2 class="font-bold text-2xl">{{ $post['title'] }}</h2>
                </a>
                <p class="font-thin text-xs"><a href="/author/{{ $post->author->username }}" class="hover:underline">{{ $post->author->name }}</a> in <a href="/category/{{ $post->category->id }}" class="hover:underline">{{ $post->category->name }}</a> | {{ $post->created_at->diffForHumans() }}</p>
                <p class="font-light indent-3 my-5">{{ Str::limit($post['content'], 150) }}</p>
                <a href="/blog/{{ $post['slug'] }}"class="text-blue-600 dark:text-blue-500 hover:underline">Read more
                    &raquo;</a>
            </div>
        @endforeach
    </article>
</x-layout>

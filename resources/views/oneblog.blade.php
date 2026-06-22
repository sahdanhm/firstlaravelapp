<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <article>

        <div class="container mt-10">
                <h2 class="font-bold text-2xl">{{ $post['title'] }}</h2>
            <p class="font-thin text-xs">{{ $post->author->name }} | {{ $post->created_at->diffForHumans() }}</p>
            <p class="font-light indent-3 my-5">{{ $post['content'] }}</p>
            <a href="/blog" class="text-blue-600 dark:text-blue-500 hover:underline">&laquo;Back</a>
        </div>
    </article>
</x-layout>

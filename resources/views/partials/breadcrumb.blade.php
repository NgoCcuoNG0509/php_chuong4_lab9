@php
$crumbs = [];
$route = Route::currentRouteName();
if ($route === 'articles.index') {
$crumbs[] = ['label' => 'Danh sách', 'url' => route('articles.index')];
} elseif ($route === 'articles.create') {
$crumbs[] = ['label' => 'Danh sách', 'url' => route('articles.index')];
$crumbs[] = ['label' => 'Tạo mới', 'url' => route('articles.create')];
} elseif ($route === 'articles.edit') {
$crumbs[] = ['label' => 'Danh sách', 'url' => route('articles.index')];
$crumbs[] = ['label' => 'Sửa', 'url' => '#'];
} elseif ($route === 'articles.show') {
$crumbs[] = ['label' => 'Danh sách', 'url' => route('articles.index')];
$crumbs[] = ['label' => 'Chi tiết', 'url' => '#'];
}
@endphp
@if(count($crumbs))
<nav aria-label="breadcrumb" style="margin-bottom:12px">
    <ol style="list-style:none;padding:0;display:flex;gap:8px">
        @foreach($crumbs as $i => $c)
        <li>
            @if($i < count($crumbs)-1)
                <a href="{{ $c['url'] }}">{{ $c['label'] }}</a> /
                @else
                <span>{{ $c['label'] }}</span>
                @endif
        </li>
        @endforeach
    </ol>
</nav>
@endif
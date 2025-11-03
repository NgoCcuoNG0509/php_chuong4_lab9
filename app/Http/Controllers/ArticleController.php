<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreArticleRequest;
use App\Models\Article;
use Illuminate\Support\Facades\Storage as FacadesStorage;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $articles = Article::latest()->get();
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreArticleRequest $request)
    {
        // $validated = $request->validate([
        //     'title' => ['required', 'string', 'max:255'],
        //     'body' => ['required', 'string', 'min:10'],
        // ]);
        // // Tạm thời: giả lưu, thực tế sẽ lưu DB ở buổi sau
        // return redirect()->route('articles.index')
        //     ->with('success', 'Tạo bài viết thành công (demo).');
        // Dữ liệu hợp lệ đã được validate
        // $validated = $request->validated();
        // // Tạm thời: giả lưu, thực tế sẽ lưu DB ở buổi sau
        // return redirect()->route('articles.index')
        //     ->with('success', 'Tạo bài viết thành công (demo).');

        $data = $request->validated();
        // Xử lý ảnh (nếu có)
        if ($request->hasFile('image')) {
            // Lưu vào disk 'public' (đường dẫn: storage/app/public/articles/...)
            $path = $request->file('image')->store('articles', 'public');
            $data['image_path'] = $path; // lưu đường dẫn tương đối
        }
        Article::create($data);
        return redirect()->route('articles.index')
            ->with('success', 'Tạo bài viết thành công');
    }

    /**
     * Display the specified resource using implicit model binding.
     *
     * @param  \App\Models\Article  $article
     * @return \Illuminate\Http\Response
     */
    public function show(\App\Models\Article $article)
    {
        // For demo, show mock article data
        return view('articles.show', ['article' => $article]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $article = ['id' => $id, 'title' => 'Tiêu đề mẫu', 'body' => 'Nội dung mẫu'];
        return view('articles.edit', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(StoreArticleRequest $request, Article $article)
    {
        // $validated = $request->validate([
        //     'title' => ['required', 'string', 'max:255'],
        //     'body' => ['required', 'string', 'min:10'],
        // ]);
        // return redirect()->route('articles.index')
        //     ->with('success', "Cập nhật bài viết #$id thành công (demo).");
        // Dữ liệu hợp lệ đã được validate
        // $validated = $request->validated();
        // // Tạm thời: giả lưu, thực tế sẽ lưu DB ở buổi sau
        // return redirect()->route('articles.index')
        //     ->with('success', 'Cập nhật bài viết #$id thành công (demo).');

        $data = $request->validated();
        if ($request->hasFile('image')) {
            // Xoá ảnh cũ (nếu có)
            if (!empty($article->image_path) && Storage::disk('public')->exists($article->image_path)) {

                Storage::disk('public')->delete($article->image_path);
            }
            $data['image_path'] = $request->file('image')->store(
                'articles',
                'public'
            );
        }
        $article->update($data);
        return redirect()->route('articles.show', $article)
            ->with('success', 'Cập nhật bài viết thành công');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return redirect()->route('articles.index')
            ->with('success', "Đã xoá bài viết #$id (demo).");
    }
}

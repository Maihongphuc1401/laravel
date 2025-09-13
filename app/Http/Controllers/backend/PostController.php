<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Models\User;
class PostController extends Controller
{
    /**
     * Hiển thị danh sách bài viết.
     */

    public function index()
    {
        $list = Post::with('topic')->paginate(10);
        return view('backend.post.index', ['list' => $list]);
    }

    /**
     * Hiển thị form tạo bài viết.
     */
    public function create()
    {
        $topics = Topic::all();
        return view('backend.post.create', ['topics' => $topics]);
    }

    /**
     * Lưu bài viết mới.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255',
            'topic_id'     => 'required|exists:topic,id',
            'type'         => 'required|in:post,page',
            'description'  => 'nullable|string',
            'detail'       => 'nullable|string',
            'thumbnail'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status'       => 'required|in:0,1',
        ]);
    
        $post = new Post();
        $post->topic_id = $request->topic_id;
        $post->title = $request->title;
        $post->slug = $request->slug ? Str::slug($request->slug, '-') : Str::slug($request->title, '-');
        $post->type = $request->type;
        $post->description = $request->description;
        $post->detail = $request->detail;
    
        // Xử lý upload ảnh
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $filename = $post->slug . '-' . time() . '.' . $extension;
    
            $folderPath = public_path('assets/images/posts');
            if (!File::exists($folderPath)) {
                File::makeDirectory($folderPath, 0755, true);
            }
    
            $file->move($folderPath, $filename);
            $post->thumbnail = $filename;
        }
    
        // Lưu thông tin người tạo (giả sử đang login)
        $post->created_by = auth()->check() ? auth()->user()->id : 1;
        $post->status = $request->status;
    
        $post->save();
    
        return redirect()->route('post.index')->with('success', 'Bài viết đã được thêm thành công!');
    }
    
    /**
     * Hiển thị chi tiết bài viết.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Hiển thị form chỉnh sửa bài viết.
     */

public function trash()
{
    $list = Post::with('topic') // load luôn dữ liệu topic
        ->onlyTrashed()
        ->orderBy('created_at', 'desc')
        ->paginate(5);

    return view('backend.post.trash', compact('list'));
}



    /**
     * Cập nhật bài viết.
     */
    public function edit(string $id)
    {
        
        $post = Post::findOrFail($id);
        $topics = Topic::all();
                return view('backend.post.edit', compact('post', 'topics'));    }

   public function update(Request $request, string $id)
{
    $request->validate([
        'title'        => 'required|string|max:255',
        'slug'         => 'nullable|string|max:255',
        'topic_id'     => 'required|exists:topic,id',
        'type'         => 'required|in:post,page',
        'description'  => 'nullable|string',
        'detail'       => 'nullable|string',
        'thumbnail'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'status'       => 'required|in:0,1',
    ]);

    $post = Post::find($id);
    if (!$post) {
        return redirect()->route('post.index')->with('error', 'Không tìm thấy thông tin');
    }

    $post->title = $request->title;
    $post->slug = $request->slug ? Str::slug($request->slug, '-') : Str::slug($request->title, '-');
    $post->topic_id = $request->topic_id;
    $post->type = $request->type;
    $post->description = $request->description ?? '';
    $post->detail = $request->detail ?? '';
    $post->status = $request->status;
    $post->updated_at = now();

    if ($request->hasFile('thumbnail')) {
        $file = $request->file('thumbnail');
        $extension = $file->getClientOriginalExtension();
        $filename = $post->slug . '-' . time() . '.' . $extension;

        $folderPath = public_path('assets/images/posts');

        if ($post->thumbnail) {
            $oldImagePath = $folderPath . '/' . $post->thumbnail;
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }
        }

        $file->move($folderPath, $filename);
        $post->thumbnail = $filename;
    }

    $post->save();

    return redirect()->route('post.index')->with('success', 'Cập nhật bài viết thành công!');
}



    /**
     * Xóa bài viết.
     */
  public function destroy(string $id)
    {
        $post = Post::withTrashed()->find($id);
        if ($post == null) {
            return redirect()->route('post.trash')->with('error', 'Không tìm thấy thông tin');
        }
        $path_delete = public_path('assets/images/posts/' . $post->thumbnail);
        if ($post->forceDelete()) {
            if (File::exists($path_delete)) {
                File::delete($path_delete);
            }
        }
        return redirect()->route('post.trash')->with('success', 'Đã xóa vĩnh viễn sản phẩm.');
    }

    public function status(string $id)
    {
        $post = post::findOrFail($id);
        $post->status = $post->status == 1 ? 0 : 1;
        $post->save();
        return redirect()->route('post.index')->with('success', 'Đã cập nhật trạng thái danh mục!');
    }
    public function delete(string $id)
{
    $post = Post::find($id);
    if ($post == null) {
        return redirect()->route('post.index')->with('error', 'không tìm thấy thông tin');
    }
    $post->delete();
    return redirect()->route('post.index')->with('success', 'xóa vào thùng rác thành công');
}
  public function restore(string $id)
    {
        $post = Post::withTrashed()->find($id);
        if (!$post) {
            return redirect()->route('post.trash')->with('error', 'Không tìm thấy sản phẩm để khôi phục.');
        }
        $post->restore();
        return redirect()->route('post.index')->with('success', 'Sản phẩm đã được khôi phục thành công.');
    }

}

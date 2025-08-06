<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use App\Models\Blog;
use App\Models\Category;
use App\Models\HomeSetting;
use App\Models\SiteSetting;
use App\Services\LinkFormatterService;
use Illuminate\Http\Request;
use Auth;

class BlogsController extends Controller
{

    protected $linkFormatter;

    public function __construct(LinkFormatterService $linkFormatter)
    {
        $this->linkFormatter = $linkFormatter;
    }

    public function index()
    {
        $data['blogs'] = Blog::getRecordAll();
        return view('front.blog.index', $data);
    }

    public function show($slug)
    {
        $getBlog = Blog::where('slug', '=', $slug)->with('similar_blogs', 'seo')->where('blogs.is_delete', '=', 0)->where('blogs.status', '=', 1)->first();

        if (!empty($getBlog)) {

            $links = $this->linkFormatter->extractLinks($getBlog->description);

            $getBlog->description = preg_replace('/<ref id="(\d+)">.*?<\/ref>/', '<sup><a href="#ref-$1">[$1]</a></sup>', $getBlog->description);

            $data['getBlog'] = $getBlog;
            $data['internalLinks'] = $links['internal'];
            $data['externalLinks'] = $links['external'];
            $data['references'] = $links['references'];
            return view('front.blog.show', $data);
        } else {
            abort(404);
        }
    }

    public function submit_blog_comment(Request $request)
    {
        $comment = new BlogComment;
        $comment->user_id = Auth::user()->id;
        $comment->blog_id = $request->blog_id;
        $comment->comment = trim($request->comment);
        $comment->save();

        return redirect()->back()->with('success', 'Your comment successfully submitted');
    }

    public function searchAjax(Request $request)
    {
        $success = false;
        $message = "";
        $keyword = $request->keyword;

        $query = Blog::query();

        if (!empty($keyword)) {
            $query->where('title', 'LIKE', "%" . $keyword . "%");
        }

        $blogs = $query->select('id', 'title', 'slug', 'created_at', 'description', 'image_name')
            ->orderBy('title', 'asc')
            ->get();

        if ($blogs->isNotEmpty()) {
            $success = true;
            $message = "List fetched successfully.";

            foreach ($blogs as $blog) {
                $imagePath = $blog->image_name ? 'storage/blog/' . $blog->id . '/' . $blog->image_name : 'img/default-sm.gif';
                $blog->imageUrl = url($imagePath);
            }
        } else {
            $message = "No blogs found.";
        }

        return response()->json([
            'data' => $blogs,
            'success' => $success,
            'message' => $message
        ]);
    }
}

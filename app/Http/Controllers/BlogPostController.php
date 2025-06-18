<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // Import the DB facade
use App\Models\alltime;
use Illuminate\Support\Facades\File;

class BlogPostController extends Controller
{
    public function index()
    {
        $posts = BlogPost::orderBy('published_at', 'desc')->paginate(6);
    
        $defaultSport = DB::table('alltimes')
        ->where('sport', '2minutes')
        ->where('category', '2minutes')
        ->where('default', 1)
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first();

        if ($defaultSport) {
        // If default = 1 exists, use this data
        $twominCounts = $defaultSport;
        
        $twominrecordDate = isset($twominCounts->date) ? Carbon::parse($twominCounts->date)->format('m/d') : null;
        $twominprofit = $twominCounts->profit;
        } else {

              // Get the last added date from the table
        $lastAddedDate = alltime::whereNotNull('sport_name')
        ->orderBy('date', 'desc')
        ->value('date'); // Get the most recent date

    if (!$lastAddedDate) {
        return response()->json(['status' => 404, 'message' => 'No data found']);
    }

    // Use the last added date as the reference date
    $today = Carbon::parse($lastAddedDate)->format('Y-m-d');

      // Fetch and sum all records with a non-null sport_name and the last added date
        $twominCounts = alltime::whereNotNull('sport_name')
        ->where('category', '2minutes')
        ->whereDate('date', $today)
        ->selectRaw('SUM(win) as win, SUM(loss) as loss, SUM(profit) as profit')
        ->first();


        $twominrecordDate = Carbon::parse($today)->format('m/d');

        if ($twominCounts->profit > 0) {
            $twominprofit = '+' . $twominCounts->profit;
        }
        else{
            $twominprofit = $twominCounts->profit;
        }

        }

   

        // Prepare data for the view
        $twominwinCount = $twominCounts->win ?? 0; // Assuming win is a column
        $twominlossCount = $twominCounts->loss ?? 0; // Assuming loss is a column
        $twominprofit = $twominprofit ?? 0; // Assuming profit is a column
        $twominsport = $twominCounts->sport_name ?? ''; // Assuming sport_name is a column
        // $twominrecordDate = isset($twominCounts->date) ? Carbon::parse($twominCounts->date)->format('m/d') : null;
        

return view('pages.blogs.index', compact('posts', 'twominwinCount','twominlossCount','twominprofit','twominsport','twominrecordDate'));
    }

    public function mediaindex()
    {
        $files = File::files(public_path('img/blog'));

        // Sort files by modification time (newest first)
        usort($files, function ($a, $b) {
            return filemtime($b) - filemtime($a);
        });

        $images = array_map(fn($file) => asset('img/blog/' . $file->getFilename()), $files);

        return view('pages.blogs.media', compact('images'));
    }

    public function list()
        {
            $imageDirectory = public_path('img/blog');
            $files = glob($imageDirectory . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);

              // Sort files by modification time (newest first)
                usort($files, function ($a, $b) {
                    return filemtime($b) - filemtime($a);
                });

            $images = array_map(fn($file) => asset('img/blog/' . basename($file)), $files);

            return response()->json(['success' => true, 'images' => $images]);
        }

    public function upload(Request $request)
    {
        $request->validate([
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $image->move(public_path('img/blog'), $image->getClientOriginalName());
            }
        }

        return response()->json(['success' => true]);
    }

public function delete(Request $request)
{
    $request->validate(['imageUrl' => 'required']);

    $imagePath = public_path(str_replace(url('/'), '', $request->imageUrl));

    if (file_exists($imagePath)) {
        unlink($imagePath); // Delete file from storage
    } else {
        return response()->json(['success' => false, 'message' => 'File not found.']);
    }

    return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
}

    public function show($id)
    {
        $post = BlogPost::with('comments.user')->findOrFail($id);


        $defaultSport = DB::table('alltimes')
        ->where('sport', '2minutes')
        ->where('category', '2minutes')
        ->where('default', 1)
        ->orderBy('date', 'desc')
        ->limit(1)
        ->first();

        if ($defaultSport) {
        // If default = 1 exists, use this data
        $twominCounts = $defaultSport;
        
        $twominrecordDate = isset($twominCounts->date) ? Carbon::parse($twominCounts->date)->format('m/d') : null;
        $twominprofit = $twominCounts->profit;
        } else {

              // Get the last added date from the table
        $lastAddedDate = alltime::whereNotNull('sport_name')
        ->orderBy('date', 'desc')
        ->value('date'); // Get the most recent date

    if (!$lastAddedDate) {
        return response()->json(['status' => 404, 'message' => 'No data found']);
    }

    // Use the last added date as the reference date
    $today = Carbon::parse($lastAddedDate)->format('Y-m-d');

      // Fetch and sum all records with a non-null sport_name and the last added date
        $twominCounts = alltime::whereNotNull('sport_name')
        ->where('category', '2minutes')
        ->whereDate('date', $today)
        ->selectRaw('SUM(win) as win, SUM(loss) as loss, SUM(profit) as profit')
        ->first();


        $twominrecordDate = Carbon::parse($today)->format('m/d');

        if ($twominCounts->profit > 0) {
            $twominprofit = '+' . $twominCounts->profit;
        }
        else{
            $twominprofit = $twominCounts->profit;
        }

        }

   

        // Prepare data for the view
        $twominwinCount = $twominCounts->win ?? 0; // Assuming win is a column
        $twominlossCount = $twominCounts->loss ?? 0; // Assuming loss is a column
        $twominprofit = $twominprofit ?? 0; // Assuming profit is a column
        $twominsport = $twominCounts->sport_name ?? ''; // Assuming sport_name is a column
        // $twominrecordDate = isset($twominCounts->date) ? Carbon::parse($twominCounts->date)->format('m/d') : null;
        

        return view('pages.blogs.show', compact('post', 'twominwinCount','twominlossCount','twominprofit','twominsport','twominrecordDate'));
    }

    public function create()
    {
        return view('pages.blogs.admin.create');
    }
    public function store(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'body' => 'required',
                'author' => 'required|string|max:255',
                'reading' => 'required|string|max:255',
                'win' => 'nullable|string|max:255',
                'loss' => 'nullable|string|max:255',
                'status' => 'nullable|string|max:255',
                'published_at' => 'required|date',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);
    
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('blog_images', 'public');
            }
    
            BlogPost::create([
                'title' => $request->title,
                'body' => $request->body,
                'author' => $request->author,
                'reading' => $request->reading,
                'win' => $request->win,
                'loss' => $request->loss,
                'status' => $request->status,
                'image' => $imagePath,
                'published_at' => Carbon::parse($request->published_at),
            ]);
    
            return redirect()->route('blogs.admin.index')->with('success', 'Post created successfully!');
        } catch (\Exception $e) {
            // Log the error for debugging
            // Log::error('BlogPost creation failed: ' . $e->getMessage());
    
            // Redirect back with input and error message
            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong while creating the post. Please try again.');
        }
    }

    public function edit($id)
    {
        $post = BlogPost::findOrFail($id);
        return view('pages.blogs.admin.edit', compact('post'));
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required',
            'author' => 'required|string|max:255',
            'reading' => 'required|string|max:255',
            'win' => 'nullable|string|max:255',
            'loss' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'published_at' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $post = BlogPost::findOrFail($id);
    
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blog_images', 'public');
            $post->image = $imagePath;
        }
    
        $post->update([
            'title' => $request->title,
            'body' => $request->body,
            'author' => $request->author,
            'reading' => $request->reading,
            'win' => $request->win,
            'loss' => $request->loss,
            'status' => $request->status,
            'published_at' =>  Carbon::parse($request->published_at),
        ]);
    
        return redirect()->route('blogs.admin.index')->with('success', 'Post updated successfully!');
    }

    public function destroy($id)
    {
        $post = BlogPost::findOrFail($id);
        $post->delete();
    
        return response()->json(['success' => 'Post deleted successfully!']);
    }

    public function adminIndex()
    {
        $posts = BlogPost::orderBy('published_at', 'desc')->paginate(10);
        return view('pages.blogs.admin.index', compact('posts'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use App\Models\Type;
use App\Models\Tag;
use App\Models\Author;
use App\Http\Requests\StoryRequest;
use App\Models\StoryType;
use App\Models\StoryTag;
use App\Models\Faq;

class StoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)

    {


        $story = Story::orderBy('id', 'DESC');

        if ($request->title != '') {
            $title = $request->title;
            $story->where('title', 'like', '%' . $title . '%');
        }

        $story = $story->paginate(10);

        return view('admin.story.index', compact('story'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $type = Type::where('status', '=', '1')->get();
        $tag = Tag::where('status', '=', '1')->get();
        $author = Author::where('status', '=', '1')->get();

        return view('admin.story.create', compact('type', 'tag', 'author'));
    }
    public function deletestory($id)
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoryRequest $request)
    {
        $story = new Story;
        $story->title = $request->title;
        $story->slug = $request->post_slug;
        $story->brief_intro = $request->brief_intro;
        $story->description = $request->description;
        $story->author_id = $request->author_id;
        $story->created_at = $request->created_at;
        if ($request->hasFile('logo')) {
            $img_logo = $request->file('logo');
            $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
            $request->logo->storeAs('public/story/logo', $fileName_img_logo);
            $data['logo'] = "" . $fileName_img_logo;
            if ($data['logo']) {
                $story->logo = $data['logo'];
            }
        }
        if ($request->hasFile('thumbnail')) {
            $img_logo = $request->file('thumbnail');
            $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
            $request->thumbnail->storeAs('public/story/thumbnail', $fileName_img_logo);
            $data['thumbnail'] = "" . $fileName_img_logo;
            if ($data['thumbnail']) {
                $story->thumbnail = $data['thumbnail'];
            }
        }
        $record = $story->save();
        if (count($request->story_cat) > 0) {
            foreach ($request->story_cat as $story_cat) {
                $catdata['story_id'] = $story->id;
                $catdata['type_id'] = $story_cat;
                $catdatasarr[] = $catdata;
            }
            StoryType::insert($catdatasarr);
        }
        if (count($request->story_tag) > 0) {
            foreach ($request->story_tag as $story_tag) {
                $tagdata['story_id'] = $story->id;
                $tagdata['tag_id'] = $story_tag;
                $tagdatasarr[] = $tagdata;
            }
            StoryTag::insert($tagdatasarr);
        }

        if (count($request->faq_questions) > 0) {
            $faq_answers = $request->faq_answers;
            foreach ($request->faq_questions as $key => $faq_question) {
                $faq_answer = $faq_answers[$key];
                $faqs['story_id'] = $story->id;
                $faqs['question'] = $faq_question;
                $faqs['answer'] = $faq_answer;
                $faqsdata[] = $faqs;
            }
            Faq::insert($faqsdata);
        }




        if ($record) {
            request()->session()->flash('success', 'Story Added successfully.');
            return redirect()->route('story.index');
        } else {
            request()->session()->flash('error', 'Something went wrong.');
            return redirect()->route('story.create');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Story  $story
     * @return \Illuminate\Http\Response
     */
    public function show(Story $story)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Story  $story
     * @return \Illuminate\Http\Response
     */
    public function edit(Story $story)
    {

        $type = Type::where('status', '=', '1')->get();
        $tag = Tag::where('status', '=', '1')->get();
        $author = Author::where('status', '=', '1')->get();
        $faqs = Faq::where('story_id', $story->id)->orderBy('id', 'ASC')->get();
        return view('admin.story.edit', compact('type', 'tag', 'author', 'story', 'faqs'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Story  $story
     * @return \Illuminate\Http\Response
     */
    public function update(StoryRequest $request, Story $story)
    {

        $story = Story::find($story->id);;
        $story->title = $request->title;
        $story->slug = $request->post_slug;
        $story->brief_intro = $request->brief_intro;
        $story->description = $request->description;
        $story->author_id = $request->author_id;
        if ($request->hasFile('logo')) {
            $img_logo = $request->file('logo');
            $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
            $request->logo->storeAs('public/story/logo', $fileName_img_logo);
            $data['logo'] = "" . $fileName_img_logo;
            if ($data['logo']) {
                $story->logo = $data['logo'];
            }
        }
        if ($request->hasFile('thumbnail')) {
            $img_logo = $request->file('thumbnail');
            $fileName_img_logo = "img-" . time() . '-' . uniqid() . '.' . $img_logo->getClientOriginalExtension();
            $request->thumbnail->storeAs('public/story/thumbnail', $fileName_img_logo);
            $data['thumbnail'] = "" . $fileName_img_logo;
            if ($data['thumbnail']) {
                $story->thumbnail = $data['thumbnail'];
            }
        }
        $record = $story->save();
        StoryType::where('story_id', $story->id)->delete();
        if (count($request->story_cat) > 0) {
            foreach ($request->story_cat as $story_cat) {
                $catdata['story_id'] = $story->id;
                $catdata['type_id'] = $story_cat;
                $catdatasarr[] = $catdata;
            }
            StoryType::insert($catdatasarr);
        }
        StoryTag::where('story_id', $story->id)->delete();
        if (count($request->story_tag) > 0) {
            foreach ($request->story_tag as $story_tag) {
                $tagdata['story_id'] = $story->id;
                $tagdata['tag_id'] = $story_tag;
                $tagdatasarr[] = $tagdata;
            }
            StoryTag::insert($tagdatasarr);
        }

        Faq::where('story_id', $story->id)->delete();
        if ($request->faq_questions != "") {
            if (count($request->faq_questions) > 0) {
                $faq_answers = $request->faq_answers;
                foreach ($request->faq_questions as $key => $faq_question) {
                    $faq_answer = $faq_answers[$key];
                    $faqs['story_id'] = $story->id;
                    $faqs['question'] = $faq_question;
                    $faqs['answer'] = $faq_answer;
                    $faqsdata[] = $faqs;
                }
                Faq::insert($faqsdata);
            }
        }


        if ($record) {
            request()->session()->flash('success', 'Story Updated successfully.');
            return redirect()->route('story.index');
        } else {
            request()->session()->flash('error', 'Something went wrong.');
            return redirect()->route('story.create');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Story  $story
     * @return \Illuminate\Http\Response
     */
    public function destroy(Story $story)
    {
        //
    }
    public function statusChange(Request $request)
    {

        Story::where('id', $request->id)->update(['status' => $request->status]);
    }
    public function removestorythumb(Request $request)
    {

        Story::where('id', $request->id)->update(['thumbnail' => '']);
    }
    public function removestorylogo(Request $request)
    {

        Story::where('id', $request->id)->update(['logo' => '']);
    }
    public function listing12(Request $request)

    {
    
        $h_search = $request->h_search;
        $story = Story::orderBy('id', 'DESC')
            ->where('status', '1');
        if ($request->h_search != '') {
            $story->where('title', 'like', '%' . $h_search . '%');
        }
        $story = $story->get();
        $catname = 'RECENT POSTS';
        $recentPosts = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        $popularpost = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('total_visit', 'DESC')
            ->limit(5)
            ->get();

        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.listing12', compact('story', 'recentPosts', 'popularpost', 'sidebartype', 'catname', 'h_search'));
    }

    public function listingn12(Request $request)
    {
        $story = Story::orderBy('id', 'DESC')
            ->where('status', '1');
        if ($request->h_search != '') {
            $h_search = $request->h_search;
            $story->where('title', 'like', '%' . $h_search . '%');
        }


        $catname = 'RECENT POSTS';
        $recentPosts = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('created_at', 'DESC');

        $popularpost = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('total_visit', 'DESC')
            ->limit(8)
            ->get();

        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.listingn12', compact('story', 'recentPosts', 'popularpost', 'sidebartype', 'catname'));
    }

    // public function listofcat12(Request $request, $slug)
    // {

    //     $story = Story::orderBy('id', 'DESC');

    //     if ($request->h_search != '') {
    //         $h_search = $request->h_search;
    //         $story->where('title', 'like', '%' . $h_search . '%');
    //     }

    //     $catname = 'RECENT POSTS';
    //     $type = Type::where('slug', $slug)->first();
    //     $sidebartype = Type::where('status', '=', '1')->get();
    //     $tid = $type->id;

    //     $story = $story->with(['Author', 'StoryType'])
    //         ->where('status', '1')
    //         ->whereHas('StoryType', function ($q) use ($slug, $tid) {
    //             $q->where('type_id', '=', $tid);
    //         })
    //         ->orderBy('created_at', 'DESC')
    //         ->paginate(10);

    //     $popularpost = Story::with(['Author', 'StoryType'])
    //         ->where('status', '1')
    //         ->orderBy('total_visit', 'DESC')
    //         ->limit(5)
    //         ->get();

    //     return view('career.listingn12', compact('story', 'popularpost', 'sidebartype', 'catname'));
    // }
    public function listofcat12(Request $request, $slug)
    {

        $story = Story::orderBy('id', 'DESC');

        $h_search = $request->h_search;
        if ($request->h_search != '') {
            $story->where('title', 'like', '%' . $h_search . '%');
        }

        $catname = 'RECENT POSTS';
        $type = Type::where('slug', $slug)->first();
        $sidebartype = Type::where('status', '=', '1')->get();
        $tid = $type->id;

        $story = $story->with(['Author', 'StoryType'])
            ->where('status', '1')
            ->whereHas('StoryType', function ($q) use ($slug, $tid) {
                $q->where('type_id', '=', $tid);
            })
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        $popularpost = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('total_visit', 'DESC')
            ->limit(5)
            ->get();

        return view('career.listing_page', compact('story', 'popularpost', 'sidebartype', 'catname', 'h_search'));
    }

    public function list(Request $request)
    {
        $story = Story::orderBy('id', 'DESC')
            ->where('status', '1');
        if ($request->h_search != '') {
            $h_search = $request->h_search;
            $story->where('title', 'like', '%' . $h_search . '%');
        }

        $story = $story->paginate(10);


        $catname = 'RECENT POSTS';
        $recentPosts = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        $popularpost = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('total_visit', 'DESC')
            ->limit(5)
            ->get();

        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.listing', compact('story', 'recentPosts', 'popularpost', 'sidebartype', 'catname'));
    }

    public function listofcat(Request $request, $slug)
    {
        // echo $slug; die;

        $story = Story::orderBy('id', 'DESC');

        if ($request->h_search != '') {
            $h_search = $request->h_search;
            $story->where('title', 'like', '%' . $h_search . '%');
        }

        $catname = 'RECENT POSTS';
        $type = Type::where('slug', $slug)->first();
        $sidebartype = Type::where('status', '=', '1')->get();
        $tid = $type->id;

        $story = $story->with(['Author', 'StoryType'])
            ->where('status', '1')
            ->whereHas('StoryType', function ($q) use ($slug, $tid) {
                $q->where('type_id', '=', $tid);
            })
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        $popularpost = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('total_visit', 'DESC')
            ->limit(5)
            ->get();

        return view('career.listing', compact('story', 'popularpost', 'sidebartype', 'catname'));
    }

    public function career_new1(Request $request)
    {
        $story = Story::orderBy('id', 'DESC')->get();
        //   print_r($story->all());

        return view('career.listing_new1', compact('story'));
    }

    public function list_new()
    {
        $story = Story::orderBy('id', 'DESC');

        if ($request->h_search != '') {
            $h_search = $request->h_search;
            $story->where('title', 'like', '%' . $h_search . '%');
        }
        $catname = 'RECENT POSTS NEW';
        $story = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('created_at', 'DESC')->paginate(10);
        //    dd($story);
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
        $sidebartype = Type::where('status', '=', '1')->get();
        return view('career.listing_new', compact('story', 'popularpost', 'sidebartype', 'catname'));
    }

    public function listing_page(Request $request)
    {
        $story = Story::orderBy('id', 'DESC')
            ->where('status', '1');
        if ($request->h_search != '') {
            $h_search = $request->h_search;
            $story->where('title', 'like', '%' . $h_search . '%');
        }

        $story = $story->paginate(10);


        $catname = 'RECENT POSTS';
        $recentPosts = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        $popularpost = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('total_visit', 'DESC')
            ->limit(5)
            ->get();

        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.listing_page', compact('story', 'recentPosts', 'popularpost', 'sidebartype', 'catname'));
    }
    public function tips_tricks(Request $request)
    {
        $story = Story::orderBy('id', 'DESC')
            ->where('status', '1');
        if ($request->h_search != '') {
            $h_search = $request->h_search;
            $story->where('title', 'like', '%' . $h_search . '%');
        }

        $story = $story->paginate(10);


        $catname = 'RECENT POSTS';
        $recentPosts = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        $popularpost = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('total_visit', 'DESC')
            ->limit(5)
            ->get();

        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.tips-tricks', compact('story', 'recentPosts', 'popularpost', 'sidebartype', 'catname'));
    }

    public function perspectives(Request $request)
    {
        $story = Story::orderBy('id', 'DESC')
            ->where('status', '1');
        if ($request->h_search != '') {
            $h_search = $request->h_search;
            $story->where('title', 'like', '%' . $h_search . '%');
        }

        $story = $story->paginate(10);


        $catname = 'RECENT POSTS';
        $recentPosts = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        $popularpost = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('total_visit', 'DESC')
            ->limit(5)
            ->get();

        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.perspective', compact('story', 'recentPosts', 'popularpost', 'sidebartype', 'catname'));
    }
    public function socialinnovations(Request $request)
    {
        $story = Story::orderBy('id', 'DESC')
            ->where('status', '1');
        if ($request->h_search != '') {
            $h_search = $request->h_search;
            $story->where('title', 'like', '%' . $h_search . '%');
        }

        $story = $story->paginate(10);


        $catname = 'RECENT POSTS';
        $recentPosts = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        $popularpost = Story::with(['Author', 'StoryType'])
            ->where('status', '1')
            ->orderBy('total_visit', 'DESC')
            ->limit(5)
            ->get();

        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.social-innovations', compact('story', 'recentPosts', 'popularpost', 'sidebartype', 'catname'));
    }
    public function videoslist(Request $request)
    {
        $story = Story::orderBy('id', 'DESC')
            ->where('status', '1');

        if ($request->h_search != '') {
            $h_search = $request->h_search;
            $story->where('title', 'like', '%' . $h_search . '%');
        }
        $story = $story->paginate(10);

        return view('career.videos', compact('story'));
    }

    public function storyetails($cat, $slug)
    {
        $storydata = Story::with(['Author', 'StoryType'])->where('slug', $slug)->first();
        if ($storydata == null) {
            return redirect('/career');
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
        $faqs = Faq::where('story_id', $storydata->id)->orderBy('id', 'ASC')->limit(20)->get();
        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.detail', compact('storydata', 'popularpost', 'sidebartype', 'faqs'));
    }

    public function storyetails1($cat, $slug)
    {
        $storydata = Story::with(['Author', 'StoryType'])->where('slug', $slug)->first();
        if ($storydata == null) {
            return redirect('/career');
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
        $faqs = Faq::where('story_id', $storydata->id)->orderBy('id', 'ASC')->limit(20)->get();
        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.detail1', compact('storydata', 'popularpost', 'sidebartype', 'faqs'));
    }

    public function storyetails2($cat, $slug)
    {
        $storydata = Story::with(['Author', 'StoryType'])->where('slug', $slug)->first();
        if ($storydata == null) {
            return redirect('/career');
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
        $faqs = Faq::where('story_id', $storydata->id)->orderBy('id', 'ASC')->limit(20)->get();
        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.careerdetails', compact('storydata', 'popularpost', 'sidebartype', 'faqs'));
    }
    public function storyetails12($cat, $slug)
    {

        $storydata = Story::with(['Author', 'StoryType'])->where('slug', $slug)->first();
        if ($storydata == null) {
            return redirect('/career');
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
        $faqs = Faq::where('story_id', $storydata->id)->orderBy('id', 'ASC')->limit(20)->get();
        $sidebartype = Type::where('status', '=', '1')->get();
        $story = Story::orderBy('id', 'DESC')
            ->where('status', '1');
        $story = $story->get();
        return view('career.careerdetails12', compact('story', 'storydata', 'popularpost', 'sidebartype', 'faqs'));
    }
    public function storyetails22($cat, $slug)
    {
        $storydata = Story::with(['Author', 'StoryType'])->where('slug', $slug)->first();
        if ($storydata == null) {
            return redirect('/career');
        }
        $popularpost = Story::with(['Author', 'StoryType'])->where('status', '1')->orderBy('total_visit', 'DESC')->limit(5)->get();
        $faqs = Faq::where('story_id', $storydata->id)->orderBy('id', 'ASC')->limit(20)->get();
        $sidebartype = Type::where('status', '=', '1')->get();

        return view('career.careerdetails12', compact('storydata', 'popularpost', 'sidebartype', 'faqs'));
    }
}

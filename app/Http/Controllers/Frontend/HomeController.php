<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\Project;
use App\Models\News;
use App\Models\CSR;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    /**
     * Homepage
     */
    public function index()
    {
        $services = Service::where('featured', 1)->orderBy('sort_order')->limit(4)->get();
        $latestNews = News::where('status', 'published')->orderBy('published_at', 'desc')->limit(3)->get();
        $projects = Project::where('featured', 1)->orderBy('sort_order')->limit(6)->get();
        $csrActivities = CSR::orderBy('sort_order')->limit(3)->get();

        return view('frontend.home', compact('services', 'latestNews', 'projects', 'csrActivities'));
    }

    /**
     * Services List
     */
    public function services()
    {
        $services = Service::orderBy('sort_order')->get();
        return view('frontend.services', compact('services'));
    }

    /**
     * Service Detail
     */
    public function serviceDetail($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        $relatedServices = Service::where('id', '!=', $service->id)->limit(3)->get();
        return view('frontend.service-detail', compact('service', 'relatedServices'));
    }

    /**
     * Projects List
     */
    public function projects()
    {
        $projects = Project::orderBy('sort_order')->paginate(6);
        return view('frontend.projects', compact('projects'));
    }

    /**
     * Project Detail
     */
    public function projectDetail($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        $relatedProjects = Project::where('id', '!=', $project->id)->limit(3)->get();
        return view('frontend.project-detail', compact('project', 'relatedProjects'));
    }

    /**
     * News List
     */
    public function news()
    {
        $newsList = News::where('status', 'published')->orderBy('published_at', 'desc')->paginate(6);
        return view('frontend.news', compact('newsList'));
    }

    /**
     * News Detail
     */
    public function newsDetail($slug)
    {
        $news = News::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $news->increment('views');
        $relatedNews = News::where('id', '!=', $news->id)->where('status', 'published')->limit(3)->get();
        return view('frontend.news-detail', compact('news', 'relatedNews'));
    }

    /**
     * CSR List
     */
    public function csr()
    {
        $activities = CSR::orderBy('sort_order')->get();
        return view('frontend.csr', compact('activities'));
    }

    /**
     * Contact Page
     */
    public function contact()
    {
        return view('frontend.contact');
    }

    /**
     * Send Contact Message
     */
    public function sendContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'nullable|string|max:20',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Logic ya kuhifadhi ujumbe kwenye database au kutuma email
        // \App\Models\Contact::create($request->all());

        return redirect()->route('contact')->with('success', 'Ujumbe wako umetumwa kikamilifu! Tutawasiliana nawe hivi karibuni.');
    }
}
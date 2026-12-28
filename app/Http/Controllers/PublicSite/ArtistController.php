<?php
namespace App\Http\Controllers\PublicSite;
use App\Http\Controllers\Controller;use App\Models\Artist;use Illuminate\Http\Request;use Illuminate\View\View;
class ArtistController extends Controller{
 public function index(Request $r):View{$artists=Artist::whereHas('music',fn($q)=>$q->where('status','published')->whereNotNull('rights_confirmed_at')->whereNotNull('rights_confirmed_by')->where('midi_disk','private')->whereNotNull('midi_path'))->withCount(['music'=>fn($q)=>$q->where('status','published')->whereNotNull('rights_confirmed_at')->whereNotNull('rights_confirmed_by')->where('midi_disk','private')->whereNotNull('midi_path')])->when($r->query('q'),fn($q,$s)=>$q->where('name','like','%'.trim($s).'%'))->orderBy('name')->paginate(24)->withQueryString();return view('public.artists.index',compact('artists'));}
 public function show(Artist $artist):View{$artist->load(['music'=>fn($q)=>$q->where('status','published')->whereNotNull('rights_confirmed_at')->whereNotNull('midi_path')->with('category')->orderBy('title'),'lyrics'=>fn($q)=>$q->where('status','published')->whereNotNull('rights_confirmed_at')->orderBy('title')]);return view('public.artists.show',compact('artist'));}
}
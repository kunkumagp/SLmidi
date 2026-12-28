<?php
namespace App\Http\Controllers\PublicSite;
use App\Http\Controllers\Controller;use App\Models\Lyric;use Illuminate\Http\Request;use Illuminate\View\View;
class LyricController extends Controller{
 public function index(Request $r):View{$lyrics=Lyric::where('status','published')->whereNotNull('rights_confirmed_at')->whereNotNull('rights_confirmed_by')->with('artists')->when($r->query('q'),fn($q,$s)=>$q->where(fn($search)=>$search->where('title','like','%'.trim($s).'%')->orWhere('body','like','%'.trim($s).'%')))->when($r->query('language'),fn($q,$l)=>$q->where('language',$l))->latest('id')->paginate(20)->withQueryString();return view('public.lyrics.index',compact('lyrics'));}
 public function show(Lyric $lyric):View{abort_unless($lyric->status==='published'&&$lyric->rights_confirmed_at&&$lyric->rights_confirmed_by,404);$lyric->load(['artists','music'=>fn($q)=>$q->where('status','published')->whereNotNull('rights_confirmed_at')->whereNotNull('rights_confirmed_by')->where('midi_disk','private')->whereNotNull('midi_path')]);return view('public.lyrics.show',compact('lyric'));}
}
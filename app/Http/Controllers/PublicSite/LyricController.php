<?php
namespace App\Http\Controllers\PublicSite;
use App\Http\Controllers\Controller;use App\Models\Lyric;
use App\Services\MidiFileService;use Illuminate\Http\Request;use Illuminate\View\View;
class LyricController extends Controller{
 public function index(Request $r):View{$filters=$r->validate(['q'=>['nullable','string','max:100'],'language'=>['nullable','in:si,en,hi']]);$lyrics=Lyric::where('status','published')->whereNotNull('rights_confirmed_at')->whereNotNull('rights_confirmed_by')->with('artists')->when($filters['q']??null,fn($q,$s)=>$q->where(fn($search)=>$search->where('title','like','%'.trim($s).'%')->orWhere('body','like','%'.trim($s).'%')))->when($filters['language']??null,fn($q,$l)=>$q->where('language',$l))->latest('id')->paginate(20)->withQueryString();return view('public.lyrics.index',compact('lyrics'));}
 public function show(Lyric $lyric,MidiFileService $files):View{abort_unless($lyric->status==='published'&&$lyric->rights_confirmed_at&&$lyric->rights_confirmed_by,404);$lyric->load(['artists','music'=>fn($q)=>$q->where('status','published')->whereNotNull('rights_confirmed_at')->whereNotNull('rights_confirmed_by')->where('midi_disk','private')->whereNotNull('midi_path')]);$lyric->setRelation('music',$lyric->music->filter(fn($song)=>$files->hasValidPrivateFile($song))->values());return view('public.lyrics.show',compact('lyric'));}
}
<?php
namespace App\Http\Controllers\Admin\Catalogue;
use App\Http\Controllers\Controller;use App\Models\Artist;use App\Support\UniqueSlug;use Illuminate\Http\Request;use Illuminate\View\View;use Illuminate\Http\RedirectResponse;
class ArtistController extends Controller{
 public function index():View{$artists=Artist::withCount(['music'=>fn($q)=>$q->where('status','published')])->orderBy('name')->paginate(20);return view('admin.artists.index',compact('artists'));}
 public function create():View{return view('admin.artists.form',['artist'=>new Artist(),'action'=>route('admin.artists.store'),'method'=>'POST']);}
 public function store(Request $r):RedirectResponse{$d=$r->validate(['name'=>['required','string','max:180'],'description'=>['nullable','string','max:5000']]);$d['slug']=UniqueSlug::generate($d['name'],Artist::class,null,180);Artist::create($d);return redirect()->route('admin.artists.index')->with('success','Artist created.');}
 public function edit(Artist $artist):View{return view('admin.artists.form',['artist'=>$artist,'action'=>route('admin.artists.update',$artist),'method'=>'PUT']);}
 public function update(Request $r,Artist $artist):RedirectResponse{$d=$r->validate(['name'=>['required','string','max:180'],'description'=>['nullable','string','max:5000']]);if($artist->name!==$d['name'])$d['slug']=UniqueSlug::generate($d['name'],Artist::class,$artist->id,180);$artist->update($d);$artist->music()->get()->each(fn ($song) => $song->forceFill(['artist' => $artist->name])->save());return redirect()->route('admin.artists.index')->with('success','Artist updated.');}
 public function destroy(Artist $artist):RedirectResponse{if($artist->music()->exists()||$artist->lyrics()->exists())return back()->with('error','This artist is linked to songs or lyrics. Remove those links before deleting the artist.');$artist->delete();return back()->with('success','Artist deleted.');}
}
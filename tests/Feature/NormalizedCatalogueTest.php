<?php

namespace Tests\Feature;

use App\Models\Artist;
use App\Models\Category;
use App\Models\Lyric;
use App\Models\Music;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NormalizedCatalogueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('private');
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_admin_can_create_artists_and_draft_lyrics_and_publication_requires_rights(): void
    {
        $this->post(route('admin.artists.store'),['name'=>'Nila Perera','description'=>'Singer'])->assertRedirect(route('admin.artists.index'));
        $artist=Artist::where('name','Nila Perera')->firstOrFail();
        $this->post(route('admin.lyrics.store'),['title'=>'Evening Song','language'=>'si','body'=>'Original test lyric','status'=>'draft','artist_ids'=>[$artist->id]])->assertRedirect(route('admin.lyrics.index'));
        $lyric=Lyric::where('title','Evening Song')->firstOrFail();
        $this->assertSame($artist->id,$lyric->artists()->firstOrFail()->id);
        $this->assertNull($lyric->rights_confirmed_at);
        $this->from(route('admin.lyrics.create'))->post(route('admin.lyrics.store'),['title'=>'No Permission','language'=>'en','body'=>'Text','status'=>'published'])->assertRedirect(route('admin.lyrics.create'))->assertSessionHasErrors('rights_confirmed');
    }

    public function test_public_lyrics_require_rights_and_render_related_artist(): void
    {
        $artist=Artist::create(['name'=>'Nila Perera','slug'=>'nila-perera']);
        $lyric=Lyric::create(['title'=>'Original Words','slug'=>'original-words','language'=>'en','body'=>'Only original text','status'=>'published','rights_confirmed_at'=>now(),'rights_confirmed_by'=>auth()->id()]);
        $lyric->artists()->attach($artist);
        auth()->logout();
        $this->get(route('lyrics.index'))->assertOk()->assertSee('Original Words');
        $this->get(route('lyrics.show',$lyric))->assertOk()->assertSee('Only original text')->assertSee('Nila Perera');
        $lyric->forceFill(['rights_confirmed_at'=>null])->save();
        $this->get(route('lyrics.show',$lyric))->assertNotFound();
    }

    public function test_music_can_link_multiple_artists_categories_and_lyrics(): void
    {
        $a=Artist::create(['name'=>'Artist A','slug'=>'artist-a']);
        $b=Artist::create(['name'=>'Artist B','slug'=>'artist-b']);
        $l=Lyric::create(['title'=>'Lyric A','slug'=>'lyric-a','language'=>'en','body'=>'Draft words','status'=>'draft']);
        $c1=Category::create(['name'=>'Category A','slug'=>'category-a','is_active'=>true]);
        $c2=Category::create(['name'=>'Category B','slug'=>'category-b','is_active'=>true]);
        $this->post(route('admin.music.store'),['title'=>'Multi Relation Song','language'=>'en','status'=>'draft','artist_ids'=>[$a->id,$b->id],'category_ids'=>[$c1->id,$c2->id],'lyric_ids'=>[$l->id]])->assertRedirect(route('admin.music.index'));
        $song=Music::where('title','Multi Relation Song')->firstOrFail();
        $this->assertCount(2,$song->artists);
        $this->assertCount(2,$song->categories);
        $this->assertSame($l->id,$song->lyrics()->firstOrFail()->id);
    }
}

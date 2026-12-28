<?php

namespace Tests\Feature;

use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamProfileTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed();
        return User::where('role', 'admin')->firstOrFail();
    }

    public function test_admin_can_create_member_with_full_cv(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.team.create'))->assertOk()->assertSee('Work experience');

        $this->actingAs($admin)->post(route('admin.team.store'), [
            'name'     => 'Jane Doe',
            'role'     => 'Lead Developer',
            'location' => 'Nairobi, Kenya',
            'bio'      => 'Short card bio.',
            'about'    => "First paragraph.\n\nSecond paragraph.",
            'skills'   => 'Laravel, React , ,AWS',
            'experience' => [
                ['title' => 'Senior Engineer', 'company' => 'Acme Ltd', 'period' => '2021 to Present', 'description' => 'Built things.'],
                ['title' => '', 'company' => '', 'period' => '', 'description' => ''],
            ],
            'education'      => [['qualification' => 'BSc Computer Science', 'institution' => 'University of Nairobi', 'period' => '2014 to 2018']],
            'certifications' => [['name' => 'AWS Solutions Architect', 'issuer' => 'Amazon', 'year' => '2023']],
            'linkedin' => 'https://linkedin.com/in/janedoe',
            'cv_file'  => UploadedFile::fake()->create('cv.pdf', 200, 'application/pdf'),
        ])->assertRedirect(route('admin.team.index'));

        $member = TeamMember::where('name', 'Jane Doe')->firstOrFail();
        $this->assertSame('jane-doe', $member->slug);
        $this->assertSame(['Laravel', 'React', 'AWS'], $member->skills);
        $this->assertCount(1, $member->experience);
        Storage::disk('public')->assertExists($member->cv_file);

        $this->get(route('about'))->assertOk()->assertSee(route('team.show', $member), false)->assertSee('View full profile');

        $this->get('/team/jane-doe')->assertOk()
            ->assertSee('Jane Doe')->assertSee('Lead Developer')->assertSee('Nairobi, Kenya')
            ->assertSee('Second paragraph.')->assertSee('Senior Engineer')->assertSee('Acme Ltd')
            ->assertSee('BSc Computer Science')->assertSee('AWS Solutions Architect')
            ->assertSee('Laravel')->assertSee('Download CV')->assertSee('"@type":"Person"', false);
    }

    public function test_admin_can_update_member_and_remove_cv(): void
    {
        Storage::fake('public');
        $admin  = $this->admin();
        $member = TeamMember::firstOrFail();
        $member->update(['cv_file' => UploadedFile::fake()->create('old.pdf', 10, 'application/pdf')->store('team/cv', 'public')]);
        $old = $member->cv_file;

        $this->actingAs($admin)->get(route('admin.team.edit', $member))->assertOk()->assertSee('View profile page');

        $this->actingAs($admin)->put(route('admin.team.update', $member), [
            'name' => $member->name, 'role' => 'CTO', 'slug' => 'the-cto', 'remove_cv' => '1',
        ])->assertRedirect();

        $member->refresh();
        $this->assertSame('the-cto', $member->slug);
        $this->assertNull($member->cv_file);
        Storage::disk('public')->assertMissing($old);
        $this->get('/team/the-cto')->assertOk()->assertSee('CTO')->assertDontSee('Download CV');
    }

    public function test_slugs_are_unique_and_unknown_profiles_404(): void
    {
        $a = TeamMember::create(['name' => 'Sam Otieno', 'role' => 'Dev']);
        $b = TeamMember::create(['name' => 'Sam Otieno', 'role' => 'Designer']);
        $this->assertSame('sam-otieno', $a->slug);
        $this->assertSame('sam-otieno-2', $b->slug);

        $this->get('/team/nobody-here')->assertNotFound();
        $this->get('/team/sam-otieno')->assertOk()->assertSee('Meet the rest of the team');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/team/sam-otieno-2', false);
    }
}

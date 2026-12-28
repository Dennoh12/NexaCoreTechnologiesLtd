<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    public function index()
    {
        $members = TeamMember::orderBy('order')->paginate(20);
        return view('admin.team.index', compact('members'));
    }

    public function create()
    {
        return view('admin.team.create', ['team' => new TeamMember()]);
    }

    public function store(Request $request)
    {
        $this->validateMember($request);

        $data          = $this->memberData($request);
        $data['order'] = TeamMember::max('order') + 1;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('team', 'public');
        }
        if ($request->hasFile('cv_file')) {
            $data['cv_file'] = $request->file('cv_file')->store('team/cv', 'public');
        }

        TeamMember::create($data);
        return redirect()->route('admin.team.index')->with('success', 'Team member added.');
    }

    public function edit(TeamMember $team)
    {
        return view('admin.team.edit', compact('team'));
    }

    public function update(Request $request, TeamMember $team)
    {
        $this->validateMember($request, $team);

        $data = $this->memberData($request);

        if ($request->hasFile('photo')) {
            if ($team->photo) Storage::disk('public')->delete($team->photo);
            $data['photo'] = $request->file('photo')->store('team', 'public');
        }

        if ($request->hasFile('cv_file')) {
            if ($team->cv_file) Storage::disk('public')->delete($team->cv_file);
            $data['cv_file'] = $request->file('cv_file')->store('team/cv', 'public');
        } elseif ($request->boolean('remove_cv') && $team->cv_file) {
            Storage::disk('public')->delete($team->cv_file);
            $data['cv_file'] = null;
        }

        $team->update($data);
        return redirect()->route('admin.team.edit', $team)->with('success', 'Team member updated.');
    }

    public function destroy(TeamMember $team)
    {
        if ($team->photo) Storage::disk('public')->delete($team->photo);
        if ($team->cv_file) Storage::disk('public')->delete($team->cv_file);
        $team->delete();
        return redirect()->route('admin.team.index')->with('success', 'Team member deleted.');
    }

    private function validateMember(Request $request, ?TeamMember $team = null): void
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'slug'      => ['nullable', 'string', 'max:255', 'alpha_dash', Rule::unique('team_members', 'slug')->ignore($team?->id)],
            'role'      => 'required|string|max:100',
            'location'  => 'nullable|string|max:255',
            'email'     => 'nullable|email|max:255',
            'phone'     => 'nullable|string|max:40',
            'website'   => 'nullable|url|max:255',
            'bio'       => 'nullable|string|max:500',
            'about'     => 'nullable|string|max:20000',
            'skills'    => 'nullable|string|max:2000',
            'linkedin'  => 'nullable|url|max:255',
            'twitter'   => 'nullable|url|max:255',
            'github'    => 'nullable|url|max:255',
            'photo'     => 'nullable|image|max:5120',
            'cv_file'   => 'nullable|file|mimes:pdf|max:10240',

            'experience'               => 'nullable|array|max:30',
            'experience.*.title'       => 'nullable|string|max:255',
            'experience.*.company'     => 'nullable|string|max:255',
            'experience.*.period'      => 'nullable|string|max:100',
            'experience.*.description' => 'nullable|string|max:3000',

            'education'                 => 'nullable|array|max:20',
            'education.*.qualification' => 'nullable|string|max:255',
            'education.*.institution'   => 'nullable|string|max:255',
            'education.*.period'        => 'nullable|string|max:100',

            'certifications'          => 'nullable|array|max:30',
            'certifications.*.name'   => 'nullable|string|max:255',
            'certifications.*.issuer' => 'nullable|string|max:255',
            'certifications.*.year'   => 'nullable|string|max:20',
        ]);
    }

    private function memberData(Request $request): array
    {
        $data = $request->only(['name', 'role', 'location', 'email', 'phone', 'website', 'bio', 'about']);

        if (filled($request->slug)) {
            $data['slug'] = Str::slug($request->slug);
        }

        $data['skills'] = collect(preg_split('/[,\n]/', (string) $request->skills))
            ->map(fn ($s) => trim($s))->filter()->unique()->values()->all();

        $data['experience']     = $this->rows($request->input('experience', []), ['title', 'company', 'period', 'description'], ['title', 'company']);
        $data['education']      = $this->rows($request->input('education', []), ['qualification', 'institution', 'period'], ['qualification', 'institution']);
        $data['certifications'] = $this->rows($request->input('certifications', []), ['name', 'issuer', 'year'], ['name']);

        $data['social_links'] = array_filter([
            'linkedin' => $request->linkedin,
            'twitter'  => $request->twitter,
            'github'   => $request->github,
        ]);

        return $data;
    }

    /** Keep only the known keys of each repeater row, and drop rows left empty. */
    private function rows(mixed $rows, array $keys, array $required): array
    {
        return collect(is_array($rows) ? $rows : [])
            ->map(fn ($row) => collect($keys)->mapWithKeys(fn ($k) => [$k => trim((string) ($row[$k] ?? ''))])->all())
            ->filter(fn ($row) => collect($required)->contains(fn ($k) => $row[$k] !== ''))
            ->values()->all();
    }
}

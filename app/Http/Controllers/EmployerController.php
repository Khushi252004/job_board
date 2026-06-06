<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EmployerController extends Controller
{
    public function index()
    {
        $user = Auth::user();
         $role = $user->role;
        // EMPLOYER DASHBOARD
        if ($user->role === 'employer') {
            // Fetch all jobs posted by this employer
            $jobs = Job::where('employer_id', $user->id)->get();

            return view('dashboard', [
                'user' => $user,
                'jobs' => $jobs,
                'role' => $role,
            ]);
            
        }

        // CANDIDATE DASHBOARD
        if ($user->role === 'candidate') {
            // Fetch jobs that the candidate has applied to
            
            $candidateId = $user->id;

    
            $appliedJobs = Application::with('job')
            ->where('candidate_id', $candidateId)
            ->get();

             // Get all "Post" jobs NOT yet applied by this candidate
            $recommendedJobs = Job::with('employer')
              ->leftJoin('applications', function ($join) use ($candidateId) {
              $join->on('jobs.id', '=', 'applications.job_id')
              ->where('applications.candidate_id', '=', $candidateId);
              })
              ->where('jobs.status', 'Post')
              ->whereNull('applications.job_id')
              ->select('jobs.*')
              ->get(); 

            // Get candidate's skills
            $skills = collect(explode(',', $user->skills))
            ->map(fn($skill) => strtolower(trim($skill)))
            ->filter()
            ->toArray();
        
            // Find new jobs matching any of the candidate's skills
             $matchingJobs = $recommendedJobs->filter(function ($job) use ($skills) {
               if (empty($skills)) return true; // show all if no skills
               $jobSkills = collect(explode(',', $job->skills_required ?? ''))
                ->map(fn($s) => strtolower(trim($s)))
                ->filter()
                ->toArray();
                 return count(array_intersect($skills, $jobSkills)) > 0;
             });

            return view('dashboard', [
                'user' => $user,
                'appliedJobs' => $appliedJobs,
                'matchingJobs' => $matchingJobs,
                'role' => $role,
            ]);
             
        }

        // ADMIN DASHBOARD (optional)
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Default fallback
        abort(403, 'Unauthorized access');
    }
 
     // Show create job form
    public function createJob() {
        return view('employer.create_job');
    }

    // Store job in database
    public function storeJob(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'salary' => 'nullable|string',
            'skills_required' => 'required|string',
        ]);

        Job::create([
            'employer_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'salary' => $request->salary,
            'skills_required' => $request->skills_required,
            'status' => 'draft',
        ]);

        return redirect()->route('dashboard')
                         ->with('success', 'Job posted successfully and waiting for admin approval.');
    }

    // View applicants for a specific job
    public function viewApplicants($job_id) {
        $job = Job::where('id', $job_id)
                  ->where('employer_id', Auth::id())
                  ->firstOrFail();

        $applications = Application::with('candidate')
                        ->where('job_id', $job_id)
                        ->get();

        return view('employer.applicants', compact('job', 'applications'));
    }

    public function applicants()
    {
        $employerId = Auth::id();

        // Fetch all applications for this employer's jobs
        $applications = Application::with(['job', 'candidate'])
            ->whereHas('job', function ($query) use ($employerId) {
                $query->where('employer_id', $employerId);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('employer.applicants', compact('applications'));
    }

    public function showJobs()
    {
        $jobs = Job::where('status', 'approved')
                ->with('employer', 'applications')
                ->get();

        return view('candidate.jobs', compact('jobs'));
    }


    //candidate profile
    public function profile(){
         $user = Auth::user();
         return view('candidate.profile', compact('user'));
    }

    // Update candidate profile
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
        // $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required','string','email:rfc,dns','regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/','email'],
            'phone' => ['required','max:10','regex:/^[0-9]{10}$/'],
            'address' => 'nullable|string|max:255',
            'skills' => 'nullable|string|max:255',
        ],[
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address (must contain @ and gmail.com).',
            'email.regex' => 'Only Gmail addresses ending with @gmail.com are allowed.',

            'phone.required' => 'Please enter your phone number.',
            'phone.max' => 'Phone number must be exactly 10 digits.',
            'phone.regex' => 'Phone number can only contain digits.',

        ]);
         // If validation fails
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }
        User::where('id', Auth::id())->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'skills' => $request->skills,
        ]);
        return redirect()->route('dashboard')->with('success', 'Profile updated successfully!');
        //return back()->with('success', 'Profile updated successfully!');
    }

    // employer edit
    public function edit($id)
    {
        $job = Job::findOrFail($id);
        $statuses = ['Draft', 'Approved', 'Post', 'Close','Removed'];
        return view('employer.edit', compact('job', 'statuses'));
    }
      // employer Update job
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'salary' => 'nullable|string',
            'skills_required' => 'required|string',
            'status' => 'required|in:Draft,Approved,Post,Close,Removed',
            
        ]);

        $job = Job::findOrFail($id);
        $job->update($request->all());
        //$job->update(['status' => $request->status]);
        return redirect()->route('dashboard')->with('success', 'Job updated successfully!');
    }

    //employer delete job
    public function destroy($id)
    {   
    // Find the job
       $job = Job::findOrFail($id);

       $job->status = 'Removed';
       $job->save();

    return redirect()->route('dashboard')->with('success', 'Job deleted successfully!');
    }
 
    public function show($id)
    {
       $job = Job::where('employer_id', Auth::id())->findOrFail($id);
       return view('employer.show', compact('job'));
    }
    // View specific candidate application
    public function viewApplication($id)
    {
         $application = Application::with(['candidate', 'job'])
             ->findOrFail($id);

       // Define possible status options
       $statuses = ['Applied', 'Reviewed', 'Contacted', 'Interview', 'Selected', 'Not Matched'];

        return view('employer.application-view', compact('application','statuses'));
    }
  
       // employer update applicant status 
   public function editApplication($id)
   {
       $application = Application::findOrFail($id);

       // Fetch distinct statuses from the applications table
        $statuses = ['Applied','Reviewed','Contacted','Interview','Selected','Not Matched'];

        return view('employer.appliccation-view', compact('application', 'statuses'));
    }

    // update applicant status
    public function updateStatus(Request $request, $id)
{
    // Validate input
    $request->validate([
        'status' => 'required|string',
    ]);

    // Find application
    $application = Application::findOrFail($id);

    // Update status
    $application->status = $request->status;
    $application->save();

    // Redirect back with success message
    return back()->with('success', 'Application status updated successfully!');
}


    // candidate dashboard filter by skilled
// public function dashboard()
// {
//     $user = Auth::user(); 
//     $candidateId = $user->id;
//     // Get all jobs the candidate has already applied to
   
   
//     $appliedJobs = DB::table('applications')
//         ->join('jobs', 'applications.job_id', '=', 'jobs.id')
//         ->join('users', 'applications.candidate_id', '=', 'users.id')
//         ->select(
//              'jobs.id AS job_id',
//              'users.id AS candidate_id',
//              'applications.status AS application_status'
//         )
//         ->where('applications.candidate_id', $candidateId)
//         ->get();

//     // Convert candidate skills into array (lowercase)
//     $skills = collect(explode(',', $user->skills))
//         ->map(fn($skill) => strtolower(trim($skill)))
//         ->filter()
//         ->toArray();

//     // Fetch all jobs that are "Post" and NOT applied by this candidate
//      $jobs = Job::with('employer')
//     ->where('status', 'Post')
//     ->whereRaw("
//         NOT EXISTS (
//             SELECT 1 FROM applications 
//             WHERE applications.job_id = jobs.id 
//               AND applications.candidate_id = ? 
//               AND applications.status = 'Applied'
//         )
//     ", [$candidateId])
//     ->get();


//     // Filter jobs based on skill match
//     $matchingJobs = $jobs->filter(function ($job) use ($skills) {
//         if (empty($skills)) return true; // If no skills, show all jobs

//         $jobSkills = collect(explode(',', $job->skills_required ?? ''))
//             ->map(fn($s) => strtolower(trim($s)))
//             ->filter()
//             ->toArray();

//         return count(array_intersect($skills, $jobSkills)) > 0;
//     });
//     // Fetch already applied jobs with their application status
//     $appliedJobs = DB::table('jobs')
//         ->join('applications', 'applications.job_id', '=', 'jobs.id')
//         ->where('applications.candidate_id', $candidateId)
//         ->select('jobs.*', 'applications.status AS application_status')
//         ->get();

  
//     return view('dashboard', compact('matchingJobs', 'appliedJobs', 'user'));

// }


//candidate
    public function apply(Request $request, $jobId)
{
    $user = Auth::user();

    // Check if already applied
    $existing = Application::where('candidate_id', $user->id)
        ->where('job_id', $jobId)
        ->first();

    if ($existing) {
        return redirect()->route('dashboard')->with('error', 'You have already applied for this job.');
    }

    // Create new application
    Application::create([
        'job_id' => $jobId,
        'candidate_id' => $user->id,
        'status' => 'Applied',
        'cover_letter' => $request->cover_letter,
    ]);

    return redirect()->route('dashboard')->with('success', 'Application submitted successfully!');
}

}

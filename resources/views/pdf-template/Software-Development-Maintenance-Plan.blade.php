<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Software Development and Maintenance Plan</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; padding: 20px;">
@php
    use Illuminate\Support\Facades\DB;
    use App\Models\TeamMember;
    $system = $version->system()->latest()->first();
    $roleCounts = $project->team()->select(DB::raw("LOWER(TRIM(role)) as role"), DB::raw("COUNT(*) as count"))
    ->groupBy(DB::raw("LOWER(TRIM(role))"))
    ->get();
@endphp

<!-- Title Section -->
<div style="text-align: center; margin-bottom: 20px;">
    <h1 style="font-size: 24px; margin: 0;">Software Development and Maintenance Plan</h1>
    <p style="margin: 0; font-size: 14px;">Project Name: <b>{{$project->name}}</b> - Version:{{$version->name}}</p>
    <p style="margin: 0; font-size: 14px;">Date: {{now()->format("d/m/y")}}</p>
</div>

<h2 style="font-size: 18px; margin-top: 40px;">1. Relevant Processes and Documents</h2>
<p style="font-size: 14px;">
    Please see the relevant processes for the following activities:
</p>
<ul>
    <li>Risk management activities incl. SOUP risks: SOP Integrated Software Development</li>
    <li>Problem resolution: SOP Problem Resolution</li>
    <li>Software development incl. deliverables, traceability, regular update of software development plan: SOP</li>
    <li>Integrated Software Development</li>
    <li>Change management: SOP Change Management</li>
    <li>SOUP List</li>
    <li>Usability engineering activities: SOP Integrated Software Development</li>
</ul>

<h2 style="font-size: 18px; margin-top: 40px;">2. Required Resources</h2>
<h3 style="font-size: 16px; margin-top: 2px;">2.1 Team</h3>
    <ul>
    @foreach ($roleCounts as $roleCount)
            <li><b>Role: </b>{{$roleCount->role}} - <b>Count: </b>{{$roleCount->count}}</li>
    @endforeach
    </ul>

<table style="width: 100%; border-collapse: collapse; font-size: 14px;">
    <thead>
    <tr>
        <th style="border: 1px solid #333; padding: 8px;">Name</th>
        <th style="border: 1px solid #333; padding: 8px;">Role</th>
        <th style="border: 1px solid #333; padding: 8px;">Responsibilities</th>
    </tr>
    </thead>
    <tbody>
    @foreach($project->team()->get() as $person)
        <tr>
            <td style="border: 1px solid #333; padding: 8px;">{{$person->name}}</td>
            <td style="border: 1px solid #333; padding: 8px;">{{$person->role}}</td>
            <td style="border: 1px solid #333; padding: 8px;">{{$person->responsibilities}}</td>
        </tr>
    @endforeach
    </tbody>
</table>


<h3 style="font-size: 16px; margin-top: 12px;">2.2 Software</h3>
<h4 style="font-size: 14px; margin-top: 2px; font-weight: bold">IEC 62304 Software Safety Classification</h4>
<p style="font-size: 14px;">{{$system->software_safety_classification}}</p>

<h4 style="font-size: 14px; margin-top: 2px; font-weight: bold">Measuring Function</h4>
<p style="font-size: 14px;">{{$system->measuring_function}}</p>

<h4 style="font-size: 14px; margin-top: 2px; font-weight: bold">Combination With Other Products</h4>
<p style="font-size: 14px;">{{$system->combination_with_other_products}}</p>

<h4 style="font-size: 14px; margin-top: 2px; font-weight: bold">Product Lifetime</h4>
<p style="font-size: 14px;">{{$system->product_lifetime}}</p>

<h4 style="font-size: 14px; margin-top: 2px; font-weight: bold">Programming Languages</h4>
<table style="width: 100%; border-collapse: collapse; font-size: 14px;">
    <thead>
    <tr>
        <th style="border: 1px solid #333; padding: 8px;">Name</th>
        <th style="border: 1px solid #333; padding: 8px;">Version</th>
    </tr>
    </thead>
    <tbody>
    @foreach($system->programmingLanguage()->get() as $p)
        <tr>
            <td style="border: 1px solid #333; padding: 8px;">{{$p->name}}</td>
            <td style="border: 1px solid #333; padding: 8px;">{{$p->version}}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<h4 style="font-size: 14px; margin-top: 12px; font-weight: bold">Development Software</h4>
<table style="width: 100%; border-collapse: collapse; font-size: 14px;">
    <thead>
    <tr>
        <th style="border: 1px solid #333; padding: 8px;">Name</th>
        <th style="border: 1px solid #333; padding: 8px;">Version</th>
    </tr>
    </thead>
    <tbody>
    @foreach($system->developmentSoftware()->get() as $p)
        <tr>
            <td style="border: 1px solid #333; padding: 8px;">{{$p->name}}</td>
            <td style="border: 1px solid #333; padding: 8px;">{{$p->version}}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<h3 style="font-size: 16px; margin-top: 12px;">2.3 System Requirement / Target Runtime</h3>
<p style="font-size: 14px;">{{$system->system_requirements}}</p>



<h2 style="font-size: 18px; margin-top: 40px;">3. Design Phases</h2>
<table style="width: 100%; border-collapse: collapse; font-size: 14px;">
    <thead>
    <tr>
        <th style="border: 1px solid #333; padding: 8px;">Title</th>
        <th style="border: 1px solid #333; padding: 8px;">Estimated Completion Date</th>
        <th style="border: 1px solid #333; padding: 8px;">Description</th>
        <th style="border: 1px solid #333; padding: 8px;">Review method</th>
    </tr>
    </thead>
    <tbody>
    @foreach($system->designPhase()->get() as $d)
        <tr>
            <td style="border: 1px solid #333; padding: 8px;">{{$d->title}}</td>
            <td style="border: 1px solid #333; padding: 8px;">{{$d->estimated_completion_date}}</td>
            <td style="border: 1px solid #333; padding: 8px;">{{$d->description}}</td>
            <td style="border: 1px solid #333; padding: 8px;">{{$d->review_method}}</td>
        </tr>
    @endforeach
    </tbody>
</table>


<!-- 4. Development Environment -->
<h2 style="font-size: 18px; margin-top: 40px;">4. Avoiding Common Software Defects Based on Selected Programming Technology</h2>
<p style="font-size: 14px;">{{ $system->avoid_common_software_defects }}</p>

<!-- 5. Documentation -->
<h2 style="font-size: 18px; margin-top: 40px;">5. Configuration Management and Version Control</h2>
<p style="font-size: 14px;">{{$system->configuration_management_and_version_control}}</p>

<!-- 6. Software Maintenance Plan -->
<h2 style="font-size: 18px; margin-top: 40px;">6. Documentation Activities</h2>
<p style="font-size: 14px;">{{$system->documentation_activities}}</p>

<!-- 7. Quality Assurance -->
<h2 style="font-size: 18px; margin-top: 40px;">7. Implementation Verification Activities</h2>
<p style="font-size: 14px;">{{$system->implementation_verification_activities}}</p>

<!-- 8. Risk Management -->
<h2 style="font-size: 18px; margin-top: 40px;">8 Software System Test Activities</h2>
<p style="font-size: 14px;">{{$system->software_system_test_activities}}</p>

<h2 style="font-size: 18px; margin-top: 40px;">9 Validation Activities</h2>
<p style="font-size: 14px;">{{$system->validation_activities}}</p>

<h2 style="font-size: 18px; margin-top: 40px;">10 Maintenance Activities</h2>
<p style="font-size: 14px;">{{$system->maintenance_activities}}</p>

<!-- Footer with copyright -->
<footer style="margin-top: 40px; text-align: center; font-size: 12px;">
    <p>Template Copyright <a href="https://openregulatory.com">openregulatory.com</a>. See <a href="https://openregulatory.com/template-license">template license</a>.</p>
</footer>
</body>
</html>

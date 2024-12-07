<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Software Development and Maintenance Plan</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; padding: 20px;">

<!-- Title Section -->
<div style="text-align: center; margin-bottom: 20px;">
    <h1 style="font-size: 24px; margin: 0;">Software Requirement List</h1>
    <p style="margin: 0; font-size: 14px;">Project Name: <b>{{$project->name}}</b> - Version:{{$version->name}}</p>
    <p style="margin: 0; font-size: 14px;">Date: {{now()->format("d/m/y")}}</p>
</div>

<h2 style="font-size: 18px; margin-top: 40px;">1. Software Requirements</h2>
<table style="width: 100%; border-collapse: collapse;">
    @foreach($version->requirement()->where('active', true)->get() as $req)
        <tr>
            <td style="width: 20%; border-bottom: 1px solid black;">{{$req->formatted_progressive_id}}</td>
            <td style="width: 80%; border-bottom: 1px solid black;">
                <p style="margin: 2px 0px 2px 2px;"><b>Software System: </b>{{$req->softwareSystem()->first()->name}}</p>
                <p style="margin: 2px 0px 2px 2px;"><b>Category: </b>{{$req->type}}</p>
                <p style="margin: 2px 0px 2px 0px;"><b>Description: </b></p>
                <p style="margin: 0px 0px 2px 2px;">{{$req->description}}</p>
                <p style="margin: 2px 0px 2px 2px;"><b>Covered by Tests: </b> @foreach($project->test()->where('testing', $req->formatted_progressive_id)->where('active', true)->get() as $r_t) {{$r_t->formatted_progressive_id}} @endforeach</p>
                <p style="margin: 2px 0px 2px 2px;"><b>Hazards: </b> @foreach($req->hazard()->where('active', true)->get() as $r_h) {{$r_h->formatted_progressive_id}}@endforeach</p>
                <p style="margin: 2px 0px 2px 2px;"><b>Risks: </b> </p>
                <p style="margin: 2px 0px 2px 2px;"><b>Risk Control Measures: </b> None</p>
            </td>
        </tr>
    @endforeach
</table>

<!-- Footer with copyright -->
<footer style="margin-top: 40px; text-align: center; font-size: 12px;">
    <p>Template Copyright <a href="https://openregulatory.com">openregulatory.com</a>. See <a href="https://openregulatory.com/template-license">template license</a>.</p>
</footer>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Software Architecture Description</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; padding: 20px;">

<!-- Title Section -->
<div style="text-align: center; margin-bottom: 20px;">
    <h1 style="font-size: 24px; margin: 0;">Software Architecture Description</h1>
    <p style="margin: 0; font-size: 14px;">Project Name: <b>{{$project->name}}</b> - Version:{{$version->name}}</p>
    <p style="margin: 0; font-size: 14px;">Date: {{now()->format("d/m/y")}}</p>
</div>

<h2 style="font-size: 18px; margin-top: 40px;">1. Regulatory References</h2>
<p style="font-size: 14px; font-weight: bold">Regulatory references:</p>
<p style="font-size: 14px">IEC 62304, para. 5.3.1 and 5.3.2 [class B, C]</p>
<p style="font-size: 14px; font-weight: bold">Relevant other documentation:</p>
<ul>
    <li>SOP Software Development</li>
    <li>User needs / stakeholder requirements</li>
    <li>Design input / software requirements</li>
</ul>

<h2 style="font-size: 18px; margin-top: 40px;">2. Software Systems</h2>
@foreach($project->softwareSystem()->get() as $ss)
    <h3 style="font-size: 16px; font-weight: bold">{{$ss->name}}</h3>
    <p style="font-size: 14px">{{$ss->description}}</p>
@endforeach

<h2 style="font-size: 18px; margin-top: 40px;">3. Software Units</h2>
<p style="font-size: 14px">Describe your internal software units. The IEC 62304 defines those as a “software item [any identifiable part of a program, i.e. source code, object code, control code, control data, etc.] that cannot be subdivided into other items”. </p>
<p style="font-size: 14px; color:red;">Must be completed</p>

<h2 style="font-size: 18px; margin-top: 40px;">4. Database</h2>
<p style="font-size: 14px">Describe your databases</p>
<p style="font-size: 14px; color:red;">Must be completed</p>

<h2 style="font-size: 18px; margin-top: 40px;">5. IT Security</h2>
<p style="font-size: 14px; color:red;">Must be completed</p>



<!-- Footer with copyright -->
<footer style="margin-top: 40px; text-align: center; font-size: 12px;">
    <p>Template Copyright <a href="https://openregulatory.com">openregulatory.com</a>. See <a href="https://openregulatory.com/template-license">template license</a>.</p>
</footer>
</body>
</html>

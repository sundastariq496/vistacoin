<!DOCTYPE html>
<html>
<head>
  <title>AlexaCoin </title>
</head>

<body>

	Dear <b>Admin</b>, <br/>
	<p>
		You have recieved a message from VistaCoin website contact us page, the details are given below:<br/>
	</p>
	<hr/>
	<p>
		<b>Name:</b> {{ $contact->name }} <br/>
		<b>Email:</b> {{ $contact->email }} <br/>
		<b>Subject:</b> {{ $contact->subject }} 
		<br/><br/>
		<b>Message:</b> {{ $contact->message }}
	</p>	
	<br/>
	Thank You,
	<br/>
	<i> VistaCoin </i>

</body>
</html>
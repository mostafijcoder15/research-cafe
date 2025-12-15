@component('mail::message')

Hello! Welcome to our project! 

@component('mail::button',['url'=>url('email-verification/'.$id)])
Click here 
@endcomponent

@endcomponent
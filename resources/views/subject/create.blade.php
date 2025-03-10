<form action="{{route('subjects.store')}}" method="post">
    @csrf
    <input type="text" name="full_name">
    <input type="hidden" name="teacher_id" value="{{auth()->user()->id}}">
    <button type="submit"> отправить форму</button>

</form>

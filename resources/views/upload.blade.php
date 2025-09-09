<div>
    <!-- Because you are alive, everything is possible. - Thich Nhat Hanh -->
    <h1>Upload file</h1>
    <form action="upload" method="post" enctype="multipart/form-data" >
        @csrf
        <input type="file" name="file" id="">
        
        <button>Upload file</button>
    </form>
</div>
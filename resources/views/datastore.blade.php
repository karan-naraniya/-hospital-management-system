<!--<form action="add" style="text-align: center;">-->
    <form action='/storedata' method="POST">
    @csrf 
    
    <input type="text" name="s_nm" placeholder="enter name"><br>
    <input type="text" name="s_email" placeholder="enter email"><br>
   <!-- @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif-->


<button type="submit">add</button>
</form>
@foreach($appointments as $item)
									<tbody>
										<tr>
											<td>
												<div class="custom-control custom-checkbox">
													<input class="custom-control-input" type="checkbox" id="1">
													<label class="custom-control-label" for="1"></label>
												</div>
											</td>
											<td>{{$item->patient->patient_id}}</td>
											<td>{{$item->hospital->name}}</td>
											<td>{{$item->department->name}}</td>
											<td>{{$item->doctor->name}}</td>
											<td>
            <!-- Update button -->
            <a href="{{ route('appointmentsedit', $appointment->appointment_id) }}">Update</a>
            <!-- Delete button -->
            <form action="{{ route('appointmentsdestroy', $appointment->appointment_id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
											<td>
												<span class="badge badge-success">Active</span>
											</td>
                                        </tr>
										@endforeach
									
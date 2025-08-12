<!-- resources/views/states.blade.php -->

<select id="country">
    <option value="">Select Country</option>
    @foreach($countries as $country)
        <option value="{{ $country->id }}">{{ $country->name }}</option>
    @endforeach
</select>

<select id="state">
    <option value="">Select State</option>
</select>

<script>
    document.getElementById('country').addEventListener('change', function () {
        var countryId = this.value;
        var stateSelect = document.getElementById('state');
        stateSelect.innerHTML = '<option value="">Loading...</option>';

        fetch('/states?country_id=' + countryId)
            .then(response => response.json())
            .then(states => {
                stateSelect.innerHTML = '<option value="">Select State</option>';
                states.forEach(state => {
                    var option = document.createElement('option');
                    option.value = state.id;
                    option.textContent = state.name;
                    stateSelect.appendChild(option);
                });
            });
    });
</script>

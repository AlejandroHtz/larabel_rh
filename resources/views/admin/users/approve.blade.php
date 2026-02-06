<form method="POST" action="{{ route('admin.users.approve', $user) }}" class="max-w-xl mx-auto">
    @csrf

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-2 mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div>
        <label>Número de empleado</label>
        <input type="text" name="employee_number" required>
    </div>

    <div>
        <label>Área</label>
        <input type="text" name="area" required>
    </div>

    <div>
        <label>Puesto</label>
        <input type="text" name="position" required>
    </div>

    <div>
        <label>Sexo</label>
        <select name="sex" required>
            <option value="">Seleccione</option>
            <option value="M">Masculino</option>
            <option value="F">Femenino</option>
        </select>
    </div>

    <div>
        <label>Supervisor</label>
        <select name="supervisor_id">
            <option value="">Sin supervisor</option>

            @foreach ($supervisors as $supervisor)
                <option value="{{ $supervisor->id }}">
                    {{ $supervisor->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Teléfono</label>
        <input type="text" name="phone">
    </div>

    <div>
        <label>Fecha de ingreso</label>
        <input type="date" name="hire_date" required>
    </div>

    <div>
        <label>Fecha de nacimiento</label>
        <input type="date" name="birth_date" required>
    </div>



    <button
        class="mt-4 bg-green-600 text-white px-4 py-2"
        type="submit"
        onclick="this.disabled=true; this.innerText='Ingresando...'; this.form.submit();">
        Aprobar usuario
    </button>
</form>

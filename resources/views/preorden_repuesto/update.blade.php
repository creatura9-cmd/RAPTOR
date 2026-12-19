@extends('layouts.app')

@section('content')

<div class="container mx-auto mt-10">
    <div class="bg-white shadow-lg rounded-lg p-6">

        <h2 class="text-2xl font-bold text-gray-700 mb-6">
            Editar Repuesto de Preorden
        </h2>

        <form action="{{ route('preorden_repuesto.update', $preordenRepuesto->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="id_preorden" class="block text-gray-700 font-bold mb-2">
                    Preorden
                </label>

                <select name="id_preorden" id="id_preorden"
                        class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">Seleccione una preorden</option>

                    @foreach($preordenes as $preorden)
                        <option value="{{ $preorden->id }}"
                            {{ old('id_preorden', $preordenRepuesto->id_preorden) == $preorden->id ? 'selected' : '' }}>
                            Preorden #{{ $preorden->id }}
                        </option>
                    @endforeach
                </select>

                @error('id_preorden')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="id_repuesto" class="block text-gray-700 font-bold mb-2">
                    Repuesto
                </label>

                <select name="id_repuesto" id="id_repuesto"
                        class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">Seleccione un repuesto</option>

                    @foreach($repuestos as $repuesto)
                        <option value="{{ $repuesto->id }}"
                            {{ old('id_repuesto', $preordenRepuesto->id_repuesto) == $repuesto->id ? 'selected' : '' }}>
                            {{ $repuesto->nombre }}
                            @if($repuesto->marca)
                                - {{ $repuesto->marca }}
                            @endif
                            - $ {{ number_format($repuesto->precio, 2, ',', '.') }}
                        </option>
                    @endforeach
                </select>

                @error('id_repuesto')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="cantidad" class="block text-gray-700 font-bold mb-2">
                    Cantidad
                </label>

                <input type="number"
                       name="cantidad"
                       id="cantidad"
                       min="1"
                       value="{{ old('cantidad', $preordenRepuesto->cantidad) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2"
                       placeholder="Ingrese la cantidad">

                @error('cantidad')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 rounded bg-blue-50 border border-blue-200 p-4">
                <p class="font-semibold text-blue-800">
                    Precio histórico de esta línea
                </p>

                <p class="text-sm text-blue-700 mt-2">
                    Precio unitario:
                    <strong>
                        $ {{ number_format((float) $preordenRepuesto->precio_unitario, 2, ',', '.') }}
                    </strong>
                </p>

                <p class="text-sm text-blue-700 mt-1">
                    Subtotal actual:
                    <strong>
                        $ {{ number_format((float) $preordenRepuesto->subtotal, 2, ',', '.') }}
                    </strong>
                </p>

                <p class="text-sm text-blue-700 mt-2">
                    El precio histórico no se modifica al editar esta línea.
                    Si cambia la cantidad, RAPTOR recalculará el subtotal
                    usando ese mismo precio.
                </p>
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    Actualizar
                </button>

                <a href="{{ route('preorden_repuesto.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                    Cancelar
                </a>
            </div>
        </form>

    </div>
</div>

@endsection
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">
    <div class="flex justify-center">
        <div class="w-full max-w-2xl">
            <div class="bg-white rounded-lg shadow-md">
                <div class="bg-gray-100 px-6 py-3 border-b border-gray-200 font-semibold">{{ __('Verifque Su Email') }}</div>

                <div class="px-6 py-4">
                    @if (session('resent'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                            {{ __('Un nuevo enlace de verificación ha sido enviado a su email.') }}
                        </div>
                    @endif

                    <p class="mb-4">
                        {{ __('Antes de continuar verifique la recepción del enlace de verificación en su email.') }}
                        {{ __('Si no recibe el email') }},
                    </p>
                    <form class="inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="text-blue-600 hover:text-blue-800 underline">
                            {{ __('click aquí para solicitar otro') }}
                        </button>.
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

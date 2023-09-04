
                @includeif('partials.errors')

                <form method="POST" action="{{ route('deserciones.store') }}" role="form"
                    enctype="multipart/form-data">
                    @csrf

                    @include('desercione.form')

                </form>
            </div>
        </div>
    </div>
</div>

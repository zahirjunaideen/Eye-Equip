<x-app-layout>
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Add New Customer</h2>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6">
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5" id="createCustomerForm">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                    <input type="text" name="name"
                        class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email"
                        class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500"
                        required>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label class="text-sm font-medium text-gray-700">Password</label>
                        <div class="flex gap-3 text-sm text-blue-600">
                            <button type="button" onclick="togglePasswordVisibility()"
                                class="hover:underline">Show/Hide</button>
                            <button type="button" onclick="generatePassword()" class="hover:underline">Generate
                                Password</button>
                        </div>
                    </div>
                    <input type="password" id="password" name="password"
                        class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-blue-500 focus:border-blue-500"
                        required>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg">
                        Create Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<script>
function generatePassword(length = 10) {
    const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()";
    let password = "";
    for (let i = 0; i < length; i++) {
        password += charset[Math.floor(Math.random() * charset.length)];
    }

    document.getElementById("password").value = password;
    document.getElementById("password_confirmation").value = password;
}

function togglePasswordVisibility() {
    const fields = ["password", "password_confirmation"];
    fields.forEach(id => {
        const field = document.getElementById(id);
        field.type = field.type === "password" ? "text" : "password";
    });
}
</script>
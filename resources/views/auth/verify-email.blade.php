<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('ご登録ありがとうございます！はじめる前に、登録されたメールアドレス宛に送信された確認メールのリンクをクリックして、メールアドレスの認証を完了してください。もしメールが届いていない場合は、再送信することもできます。') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('新しい確認用リンクを登録時のメールアドレスへ送信しました。メールボックスをご確認ください。') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <!-- 認証メール再送信ボタン -->
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <div>
                <x-primary-button>
                    {{ __('確認メールを再送信する') }}
                </x-primary-button>
            </div>
        </form>

        <!-- ログアウトボタン -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('ログアウト') }}
            </button>
        </form>
    </div>
</x-guest-layout>

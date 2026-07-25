<x-app-layout>
    <x-slot name="header">
        <form action="/logout" method="post">
            @csrf
            <button
                class="px-5 py-1.5 border border-[#ddd8d3] text-[#c4bab0] bg-white rounded hover:bg-gray-50 transition lowercase text-sm">
                logout
            </button>
        </form>
    </x-slot>

    <div class="min-h-screen bg-white py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <!-- タイトル -->
            <h2 class="text-center text-2xl font-serif text-amber-900 mb-6">
                Contact
            </h2>

            <!-- フォーム -->
            <div class="mb-4">
                <form class="flex flex-col gap-5" action="/admin" method="get">

                    <!-- 名前 -->
                    <div class="flex flex-wrap items-center gap-3">
                        <div>
                            お名前 <span class="text-red-500">※</span>
                        </div>

                        <div class="flex-1 min-w-[200px]">
                            <input
                                type="text"
                                name="last_name"
                                value="{{ request('last_name') }}"
                                placeholder="例：山田"
                                class="w-full px-4 py-2 bg-white border border-[#ddd8d3] rounded text-gray-700 placeholder-[#c4bab0] focus:outline-none focus:border-amber-500" />
                        </div>

                        <div class="flex-1 min-w-[200px]">
                            <input
                                type="text"
                                name="first_name"
                                value="{{ request('first_name') }}"
                                placeholder="例：太郎"
                                class="w-full px-4 py-2 bg-white border border-[#ddd8d3] rounded text-gray-700 placeholder-[#c4bab0] focus:outline-none focus:border-amber-500" />
                        </div>
                    </div>

                    <!-- 性別 -->
                    <div class="flex flex-wrap items-center gap-3">
                        <div>
                            性別 <span class="text-red-500">※</span>
                        </div>

                        <label class="flex items-center gap-2">
                            <input
                                type="radio"
                                name="gender"
                                value="1"
                                {{ request('gender') == '1' ? 'checked' : '' }}>
                            <span>男性</span>
                        </label>

                        <label class="flex items-center gap-2">
                            <input
                                type="radio"
                                name="gender"
                                value="2"
                                {{ request('gender') == '2' ? 'checked' : '' }}>
                            <span>女性</span>
                        </label>

                        <label class="flex items-center gap-2">
                            <input
                                type="radio"
                                name="gender"
                                value="3"
                                {{ request('gender') == '3' ? 'checked' : '' }}>
                            <span>その他</span>
                        </label>
                    </div>

                    <!-- メール -->
                    <div class="flex flex-wrap items-center gap-3">
                        <div>
                            メールアドレス <span class="text-red-500">※</span>
                        </div>

                        <div class="flex-1 min-w-[200px]">
                            <input
                                type="email"
                                name="email"
                                value="{{ request('email') }}"
                                placeholder="test@example.com"
                                class="w-full px-4 py-2 bg-white border border-[#ddd8d3] rounded text-gray-700 placeholder-[#c4bab0] focus:outline-none focus:border-amber-500" />
                        </div>
                    </div>

                    <!-- 電話番号 -->
                    <div class="flex flex-wrap items-center gap-3">
                        <div>
                            電話番号 <span class="text-red-500">※</span>
                        </div>

                        <div class="flex items-center gap-2 flex-1">
                            <input
                                type="text"
                                name="tel1"
                                value="{{ request('tel1') }}"
                                maxlength="4"
                                placeholder="090"
                                class="w-20 px-4 py-2 bg-white border border-[#ddd8d3] rounded text-gray-700 text-center placeholder-[#c4bab0] focus:outline-none focus:border-amber-500" />

                            <span>-</span>

                            <input
                                type="text"
                                name="tel2"
                                value="{{ request('tel2') }}"
                                maxlength="4"
                                placeholder="1234"
                                class="w-24 px-4 py-2 bg-white border border-[#ddd8d3] rounded text-gray-700 text-center placeholder-[#c4bab0] focus:outline-none focus:border-amber-500" />

                            <span>-</span>

                            <input
                                type="text"
                                name="tel3"
                                value="{{ request('tel3') }}"
                                maxlength="4"
                                placeholder="5678"
                                class="w-24 px-4 py-2 bg-white border border-[#ddd8d3] rounded text-gray-700 text-center placeholder-[#c4bab0] focus:outline-none focus:border-amber-500" />
                        </div>
                    </div>

                    <!-- 住所 -->
                    <div class="flex flex-wrap items-start gap-3">
                        <div class="pt-2">
                            住所 <span class="text-red-500">※</span>
                        </div>

                        <div class="flex-1 min-w-[300px] space-y-3">

                            <input
                                type="text"
                                name="address"
                                value="{{ request('address') }}"
                                placeholder="例：東京都渋谷区千駄ヶ谷1-2-3"
                                class="w-full px-4 py-2 bg-white border border-[#ddd8d3] rounded text-gray-700 placeholder-[#c4bab0] focus:outline-none focus:border-amber-500" />

                            <!-- 建物名 -->
                            <div class="flex items-center gap-3">
                                <div class="whitespace-nowrap">
                                    建物名
                                </div>

                                <input
                                    type="text"
                                    name="building"
                                    value="{{ request('building') }}"
                                    placeholder="例：千駄ヶ谷マンション305"
                                    class="flex-1 px-4 py-2 bg-white border border-[#ddd8d3] rounded text-gray-700 placeholder-[#c4bab0] focus:outline-none focus:border-amber-500" />
                            </div>
                        </div>
                    </div>

                    <!-- お問い合わせ種類 -->
                    <div class="flex flex-wrap items-center gap-3">
                        <div>
                            お問い合わせの種類 <span class="text-red-500">※</span>
                        </div>

                        <div class="min-w-[250px] flex-1">
                            <select
                                name="category_id"
                                class="w-full px-4 py-2 bg-white border border-[#ddd8d3] rounded text-[#9a938c] focus:outline-none focus:border-amber-500">

                                <option value="">お問い合わせの種類</option>
                                <option value="">キーワード</option>
                                <option value="">性別</option>
                                <option value="">カテゴリ</option>
                                <option value="">日付</option>

                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->content }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    <!-- タグ -->
                    <div class="flex flex-wrap items-center gap-3">
                        <div>
                            タグ
                        </div>

                        <div class="flex flex-wrap gap-3">

                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="tag[]" value="question">
                                <span>質問</span>
                            </label>

                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="tag[]" value="request">
                                <span>要望</span>
                            </label>

                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="tag[]" value="bug">
                                <span>不具合報告</span>
                            </label>

                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="tag[]" value="opinion">
                                <span>意見</span>
                            </label>

                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="tag[]" value="other">
                                <span>その他</span>
                            </label>

                        </div>
                    </div>

                    <!-- お問い合わせ内容 -->
                    <div class="flex flex-wrap items-start gap-3">
                        <div class="pt-2">
                            お問い合わせ内容 <span class="text-red-500">※</span>
                        </div>

                        <div class="flex-1 min-w-[300px]">
                            <textarea
                                name="content"
                                rows="5"
                                placeholder="お問い合わせ内容をご記載ください"
                                class="w-full px-4 py-2 bg-white border border-[#ddd8d3] rounded text-gray-700 placeholder-[#c4bab0] focus:outline-none focus:border-amber-500">{{ request('content') }}</textarea>
                        </div>
                    </div>

                    <!-- ボタン -->
                    <div class="text-center mt-6">
                        <button
                            type="submit"
                            class="px-6 py-2 bg-[#82746a] text-white rounded hover:bg-[#6b5f57]">
                            確認画面
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
@php
    $zakahLabels = [
        'wealth' => arabic_text('المال'),
        'crops' => arabic_text('الزروع والثمار'),
        'livestock' => arabic_text('الأنعام'),
        'fitra' => arabic_text('الفطرة'),
        'minerals' => arabic_text('المعادن'),
        'rikaz' => arabic_text('الركاز'),
        'sheep' => arabic_text('شاة'),
        'sheepPlural' => arabic_text('شياه'),
        'camelBintMakhad' => arabic_text('بنت مخاض'),
        'camelBintLabun' => arabic_text('بنت لبون'),
        'camelHiqqa' => arabic_text('حقة'),
        'camelJadha' => arabic_text('جذعة'),
        'camelBintLabunPlural' => arabic_text('بنتا لبون'),
        'camelHiqqaPlural' => arabic_text('حقتان'),
        'cattleTabi' => arabic_text('تبيع أو تبيعة'),
        'cattleTabiPlural' => arabic_text('تبيعان أو تبيعتان'),
        'cattleMusinna' => arabic_text('مسنة'),
        'cattleMusinnaPlural' => arabic_text('مسنتان'),
        'noZakah' => arabic_text('لا تجب الزكاة عند هذا العدد'),
    ];
@endphp

<div
    class="-top-12! sm:top-0! absolute inset-0 flex items-center justify-center px-3 py-4 sm:px-6 sm:py-6"
    data-zakah-calculator
    x-cloak
    x-show="views['zakah-calculator'].isOpen"
    x-transition:enter="transition-all ease-out duration-500 delay-150"
    x-transition:enter-start="opacity-0 translate-y-3 blur-[2px]"
    x-transition:enter-end="opacity-100 translate-y-0 blur-0"
    x-transition:leave="transition-opacity ease-in duration-180!"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0!"
    x-data="zakahCalculator({
        labels: @js($zakahLabels),
        useWesternNumerals: @js(arabic_text('1') === '1'),
    })"
>
    <section
        class="border-primary-300/45 bg-white/94 dark:bg-slate-950/92 [&_.zakah-number-input]:focus:border-primary-500 [&_.zakah-number-input]:focus:ring-primary-500/25 [&_.zakah-select-input]:focus:border-primary-500 [&_.zakah-select-input]:focus:ring-primary-500/25 [&_.zakah-result-card]:border-primary-300/60 [&_.zakah-result-card]:bg-primary-50/65 [&_.zakah-result-card]:text-primary-950 [&_.zakah-result-label]:text-primary-900/70 [&_.zakah-result-note]:text-primary-900/70 [&_.zakah-due-row]:border-primary-400/25 dark:[&_.zakah-result-card]:border-primary-700/55 dark:[&_.zakah-result-card]:bg-primary-950/40 dark:[&_.zakah-result-card]:text-primary-50 dark:[&_.zakah-result-label]:text-primary-100/70 dark:[&_.zakah-result-note]:text-primary-100/70 relative flex h-full w-full max-w-5xl flex-col overflow-hidden rounded-[1.7rem] border shadow-2xl shadow-slate-950/15 backdrop-blur-md sm:rounded-[2rem] [&_.zakah-due-row]:mt-3 [&_.zakah-due-row]:flex [&_.zakah-due-row]:items-center [&_.zakah-due-row]:justify-between [&_.zakah-due-row]:gap-4 [&_.zakah-due-row]:border-t [&_.zakah-due-row]:pt-3 [&_.zakah-due-row]:text-sm/7 [&_.zakah-due-row]:font-bold [&_.zakah-number-input]:block [&_.zakah-number-input]:w-full [&_.zakah-number-input]:rounded-xl [&_.zakah-number-input]:border-slate-300 [&_.zakah-number-input]:bg-white/85 [&_.zakah-number-input]:text-sm [&_.zakah-number-input]:focus:ring-2 dark:[&_.zakah-number-input]:border-slate-700 dark:[&_.zakah-number-input]:bg-slate-900 dark:[&_.zakah-number-input]:text-slate-100 [&_.zakah-result-card]:rounded-2xl [&_.zakah-result-card]:border [&_.zakah-result-card]:p-4 [&_.zakah-result-label]:block [&_.zakah-result-label]:text-xs/6 [&_.zakah-result-note]:mt-2 [&_.zakah-result-note]:text-xs/6 [&_.zakah-result-value]:mt-1 [&_.zakah-result-value]:block [&_.zakah-result-value]:text-base/7 [&_.zakah-result-value]:font-bold [&_.zakah-select-input]:block [&_.zakah-select-input]:w-full [&_.zakah-select-input]:rounded-xl [&_.zakah-select-input]:border-slate-300 [&_.zakah-select-input]:bg-white/85 [&_.zakah-select-input]:text-sm [&_.zakah-select-input]:focus:ring-2 dark:[&_.zakah-select-input]:border-slate-700 dark:[&_.zakah-select-input]:bg-slate-900 dark:[&_.zakah-select-input]:text-slate-100"
        aria-labelledby="zakah-calculator-title"
    >
        <div
            class="border-primary-200/70 dark:border-primary-800/70 from-primary-50/90 dark:from-primary-950/55 relative flex items-start justify-between gap-4 overflow-hidden border-b bg-gradient-to-l via-white to-white px-4 py-4 sm:px-7 sm:py-5 dark:via-slate-950 dark:to-slate-950">
            <div class="min-w-0">
                <p
                    class="text-primary-600 dark:text-primary-300 text-xs font-semibold tracking-[0.12em] sm:text-sm">
                    {{ arabic_text('الزكاة') }}
                </p>
                <h1
                    class="text-primary-950 dark:text-primary-50 mt-1 text-xl font-bold sm:text-2xl"
                    id="zakah-calculator-title"
                >
                    {{ arabic_text('حاسبة الزكاة') }}
                </h1>
                <p class="text-primary-900/70 dark:text-primary-100/70 mt-1 max-w-2xl text-xs/6 sm:text-sm/7">
                    {{ arabic_text('أدخل ما ينطبق عليك لعرض النصاب والمقدار التقديري للزكاة.') }}
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <button
                    class="border-primary-300/70 text-primary-800 hover:border-primary-400 hover:bg-primary-50 dark:border-primary-700 dark:text-primary-100 dark:hover:bg-primary-900/40 rounded-xl border bg-white/75 px-3 py-2 text-xs font-semibold shadow-sm transition sm:px-4 sm:text-sm dark:bg-slate-900/70"
                    type="button"
                    x-on:click="reset()"
                >
                    {{ arabic_text('مسح البيانات') }}
                </button>
                <button
                    class="bg-primary-600 hover:bg-primary-700 focus-visible:ring-primary-400 grid h-10 w-10 place-items-center rounded-xl text-white transition focus-visible:outline-none focus-visible:ring-2"
                    type="button"
                    aria-label="{{ arabic_text('العودة إلى الرئيسية') }}"
                    x-on:click="$viewNav('main-menu')"
                >
                    <x-icon
                        class="h-5 w-5"
                        name="heroicon-o-arrow-right"
                    />
                </button>
            </div>
        </div>

        <div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
            <div
                class="border-primary-200/60 bg-primary-50/45 dark:border-primary-800/60 dark:bg-primary-950/25 mx-4 mt-4 flex flex-col gap-3 rounded-2xl border px-3 py-3 sm:mx-7 sm:mt-5 sm:flex-row sm:items-end sm:justify-between sm:px-4 sm:py-4">
                <p class="text-primary-900/75 dark:text-primary-100/75 max-w-2xl text-xs/6 sm:text-sm/7">
                    {{ arabic_text('الحساب تقديري ومبني على الأنصبة والمقادير المذكورة في المصادر العلمية أدناه؛ راجع أهل العلم فيما يختلف فيه الاجتهاد.') }}
                </p>
                <label class="block w-full space-y-1 sm:w-44">
                    <span class="text-primary-900 dark:text-primary-100 block text-xs font-semibold">
                        {{ arabic_text('رمز العملة (اختياري)') }}
                    </span>
                    <input
                        class="focus:border-primary-500 focus:ring-primary-500/25 border-primary-200 dark:border-primary-800 w-full rounded-xl bg-white text-sm shadow-sm transition placeholder:text-slate-400 focus:ring-2 dark:bg-slate-900 dark:text-slate-50"
                        data-zakah-input="currency"
                        type="text"
                        maxlength="8"
                        autocomplete="off"
                        placeholder="{{ arabic_text('مثال: ر.س') }}"
                        x-model="currencyLabel"
                    >
                </label>
            </div>

            <nav
                class="border-primary-100 dark:border-primary-900/70 mt-3 flex shrink-0 gap-2 overflow-x-auto border-b px-4 py-3 sm:px-7"
                role="tablist"
                aria-label="{{ arabic_text('أقسام حاسبة الزكاة') }}"
            >
                <template
                    x-for="tab in categories"
                    :key="tab.key"
                >
                    <button
                        class="focus-visible:ring-primary-400 shrink-0 rounded-xl border px-4 py-2.5 text-xs font-semibold transition focus-visible:outline-none focus-visible:ring-2 sm:text-sm"
                        type="button"
                        role="tab"
                        x-bind:id="`zakah-tab-${tab.key}`"
                        x-bind:aria-controls="`zakah-panel-${tab.key}`"
                        x-bind:aria-selected="category === tab.key"
                        x-bind:class="category === tab.key ?
                            'border-primary-700 bg-primary-700 text-white shadow-md shadow-primary-900/15' :
                            'border-transparent text-primary-800 hover:border-primary-200 hover:bg-primary-50 dark:border-transparent dark:text-primary-100 dark:hover:border-primary-800 dark:hover:bg-primary-900/40'"
                        x-on:click="category = tab.key"
                        x-text="tab.label"
                    ></button>
                </template>
            </nav>

            <div
                class="[&_.zakah-result-card]:border-primary-200/80 [&_.zakah-result-card]:to-primary-50/70 [&_.zakah-result-label]:text-primary-700 [&_.zakah-result-value]:text-primary-950 [&_.zakah-result-note]:bg-primary-50/80 [&_.zakah-result-note]:text-primary-900/75 [&_.zakah-due-row]:border-primary-200 [&_.zakah-due-row]:bg-primary-100/70 [&_.zakah-due-row]:text-primary-950 dark:[&_.zakah-result-card]:border-primary-800/80 dark:[&_.zakah-result-card]:to-primary-950/40 dark:[&_.zakah-result-label]:text-primary-300 dark:[&_.zakah-result-value]:text-primary-50 dark:[&_.zakah-result-note]:bg-primary-950/50 dark:[&_.zakah-result-note]:text-primary-100/75 dark:[&_.zakah-due-row]:border-primary-800 dark:[&_.zakah-due-row]:bg-primary-950/70 dark:[&_.zakah-due-row]:text-primary-50 flex-1 px-4 pb-5 pt-2 sm:px-7 sm:pb-7 sm:pt-3 [&_.zakah-due-row]:rounded-2xl [&_.zakah-due-row]:border [&_.zakah-due-row]:px-4 [&_.zakah-due-row]:py-3 [&_.zakah-due-row]:font-semibold [&_.zakah-number-input]:w-full [&_.zakah-number-input]:rounded-xl [&_.zakah-number-input]:border-slate-200 [&_.zakah-number-input]:bg-white [&_.zakah-number-input]:px-4 [&_.zakah-number-input]:py-3 [&_.zakah-number-input]:text-base [&_.zakah-number-input]:shadow-sm [&_.zakah-number-input]:transition [&_.zakah-number-input]:placeholder:text-slate-400 dark:[&_.zakah-number-input]:border-slate-700 dark:[&_.zakah-number-input]:bg-slate-900 dark:[&_.zakah-number-input]:text-slate-50 [&_.zakah-result-card]:rounded-3xl [&_.zakah-result-card]:bg-gradient-to-br [&_.zakah-result-card]:from-white [&_.zakah-result-card]:p-5 [&_.zakah-result-card]:shadow-sm dark:[&_.zakah-result-card]:from-slate-900 [&_.zakah-result-label]:text-sm [&_.zakah-result-note]:rounded-xl [&_.zakah-result-note]:px-3 [&_.zakah-result-note]:py-2 [&_.zakah-result-value]:text-2xl [&_.zakah-result-value]:font-bold [&_.zakah-select-input]:w-full [&_.zakah-select-input]:rounded-xl [&_.zakah-select-input]:border-slate-200 [&_.zakah-select-input]:bg-white [&_.zakah-select-input]:px-4 [&_.zakah-select-input]:py-3 [&_.zakah-select-input]:text-base [&_.zakah-select-input]:shadow-sm [&_.zakah-select-input]:transition dark:[&_.zakah-select-input]:border-slate-700 dark:[&_.zakah-select-input]:bg-slate-900 dark:[&_.zakah-select-input]:text-slate-50">
                <section
                    class="space-y-4"
                    id="zakah-panel-wealth"
                    role="tabpanel"
                    aria-labelledby="zakah-tab-wealth"
                    x-show="category === 'wealth'"
                >
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('كمية الذهب (غرام)') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="gold-grams"
                                type="number"
                                min="0"
                                step="any"
                                inputmode="decimal"
                                x-model.number="money.goldGrams"
                            >
                        </label>
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('سعر غرام الذهب') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="gold-price"
                                type="number"
                                min="0"
                                step="any"
                                inputmode="decimal"
                                x-model.number="money.goldPrice"
                            >
                        </label>
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('كمية الفضة (غرام)') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="silver-grams"
                                type="number"
                                min="0"
                                step="any"
                                inputmode="decimal"
                                x-model.number="money.silverGrams"
                            >
                        </label>
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('سعر غرام الفضة') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="silver-price"
                                type="number"
                                min="0"
                                step="any"
                                inputmode="decimal"
                                x-model.number="money.silverPrice"
                            >
                        </label>
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('النقد والمدخرات') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="cash"
                                type="number"
                                min="0"
                                step="any"
                                inputmode="decimal"
                                x-model.number="money.cash"
                            >
                        </label>
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('قيمة عروض التجارة') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="trade"
                                type="number"
                                min="0"
                                step="any"
                                inputmode="decimal"
                                x-model.number="money.trade"
                            >
                        </label>
                    </div>

                    <div
                        class="border-primary-200/70 dark:border-primary-800/70 bg-primary-50/65 dark:bg-primary-950/35 grid gap-3 rounded-2xl border p-4 sm:grid-cols-2 sm:items-end">
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('أساس نصاب النقود') }}
                            </span>
                            <select
                                class="zakah-select-input"
                                data-zakah-input="wealth-nisab-basis"
                                x-model="money.nisabBasis"
                            >
                                <option value="silver">{{ arabic_text('الفضة: 595 غرامًا') }}</option>
                                <option value="gold">{{ arabic_text('الذهب: 85 غرامًا') }}</option>
                            </select>
                        </label>
                        <label
                            class="flex min-h-11 items-center gap-3 text-sm font-semibold text-slate-800 dark:text-slate-100"
                        >
                            <input
                                class="text-primary-600 focus:ring-primary-500 h-4 w-4 rounded border-slate-300"
                                data-zakah-input="wealth-hawl"
                                type="checkbox"
                                x-model="money.hawlElapsed"
                            >
                            <span>{{ arabic_text('اكتمل الحول الهجري') }}</span>
                        </label>
                    </div>

                    <div class="zakah-result-card">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <p>
                                <span class="zakah-result-label">{{ arabic_text('إجمالي المال المحتسب') }}</span>
                                <strong class="zakah-result-value">
                                    <span x-text="formatAmount(totalWealth)"></span>
                                    <span
                                        x-show="currencyLabel"
                                        x-text="currencyLabel"
                                    ></span>
                                </strong>
                            </p>
                            <p>
                                <span class="zakah-result-label">{{ arabic_text('قيمة النصاب المختار') }}</span>
                                <strong class="zakah-result-value">
                                    <span x-text="formatAmount(wealthNisab)"></span>
                                    <span
                                        x-show="currencyLabel"
                                        x-text="currencyLabel"
                                    ></span>
                                </strong>
                            </p>
                        </div>
                        <p
                            class="zakah-result-note"
                            x-show="wealthNisab <= 0"
                        >
                            {{ arabic_text('أدخل سعر غرام الذهب أو الفضة لحساب النصاب.') }}
                        </p>
                        <p
                            class="zakah-result-note"
                            x-show="wealthNisab > 0 && !money.hawlElapsed"
                        >
                            {{ arabic_text('تجب زكاة المال بعد بلوغ النصاب وتمام حول هجري.') }}
                        </p>
                        <p
                            class="zakah-result-note"
                            x-show="money.hawlElapsed && wealthNisab > 0 && totalWealth < wealthNisab"
                        >
                            {{ arabic_text('المجموع أقل من النصاب المختار.') }}
                        </p>
                        <p
                            class="zakah-due-row"
                            aria-live="polite"
                            x-show="wealthZakah > 0"
                        >
                            <span>{{ arabic_text('الزكاة المقدّرة (2.5%)') }}</span>
                            <strong>
                                <span x-text="formatAmount(wealthZakah)"></span>
                                <span
                                    x-show="currencyLabel"
                                    x-text="currencyLabel"
                                ></span>
                            </strong>
                        </p>
                    </div>
                </section>

                <section
                    class="space-y-4"
                    id="zakah-panel-crops"
                    role="tabpanel"
                    aria-labelledby="zakah-tab-crops"
                    x-show="category === 'crops'"
                >
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('وزن المحصول بعد التصفية (كغ)') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="crop-kilograms"
                                type="number"
                                min="0"
                                step="any"
                                inputmode="decimal"
                                x-model.number="crops.kilograms"
                            >
                        </label>
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('تقدير نصاب خمسة أوسق') }}
                            </span>
                            <select
                                class="zakah-select-input"
                                data-zakah-input="crop-nisab"
                                x-model.number="crops.nisabKilograms"
                            >
                                <option value="612">{{ arabic_text('612 كغ') }}</option>
                                <option value="653">{{ arabic_text('653 كغ') }}</option>
                            </select>
                        </label>
                        <label class="block space-y-1.5 sm:col-span-2">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('طريقة السقي') }}
                            </span>
                            <select
                                class="zakah-select-input"
                                data-zakah-input="crop-irrigation"
                                x-model="crops.irrigation"
                            >
                                <option value="rain">{{ arabic_text('بلا مؤونة (10%)') }}</option>
                                <option value="cost">{{ arabic_text('بمؤونة (5%)') }}</option>
                            </select>
                        </label>
                    </div>
                    <div class="zakah-result-card">
                        <p class="zakah-result-label">
                            {{ arabic_text('النصاب: خمسة أوسق، أي 300 صاع؛ ويختلف تقديرها بالوزن بين 612 و653 كغ.') }}
                        </p>
                        <p
                            class="zakah-due-row mt-3"
                            aria-live="polite"
                        >
                            <span>{{ arabic_text('المقدار الواجب') }} (<span
                                    x-text="formatAmount(cropRate * 100, 0)"></span>%)</span>
                            <strong><span x-text="formatAmount(cropZakah)"></span> {{ arabic_text('كغ') }}</strong>
                        </p>
                        <p
                            class="zakah-result-note"
                            x-show="crops.kilograms > 0 && cropZakah === 0"
                        >
                            {{ arabic_text('لم يبلغ المحصول النصاب المحدد.') }}
                        </p>
                    </div>
                </section>

                <section
                    class="space-y-4"
                    id="zakah-panel-livestock"
                    role="tabpanel"
                    aria-labelledby="zakah-tab-livestock"
                    x-show="category === 'livestock'"
                >
                    <div class="grid gap-3 sm:grid-cols-3">
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('عدد الإبل') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="camels"
                                type="number"
                                min="0"
                                step="1"
                                inputmode="numeric"
                                x-model.number="livestock.camels"
                            >
                        </label>
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('عدد البقر') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="cattle"
                                type="number"
                                min="0"
                                step="1"
                                inputmode="numeric"
                                x-model.number="livestock.cattle"
                            >
                        </label>
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('عدد الغنم') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="sheep"
                                type="number"
                                min="0"
                                step="1"
                                inputmode="numeric"
                                x-model.number="livestock.sheep"
                            >
                        </label>
                    </div>
                    <div
                        class="border-primary-200/70 dark:border-primary-800/70 bg-primary-50/65 dark:bg-primary-950/35 grid gap-3 rounded-2xl border p-4 sm:grid-cols-2">
                        <label
                            class="flex items-center gap-3 text-sm font-semibold text-slate-800 dark:text-slate-100">
                            <input
                                class="text-primary-600 focus:ring-primary-500 h-4 w-4 rounded border-slate-300"
                                data-zakah-input="livestock-hawl"
                                type="checkbox"
                                x-model="livestock.hawlElapsed"
                            >
                            <span>{{ arabic_text('اكتمل الحول الهجري') }}</span>
                        </label>
                        <label
                            class="flex items-center gap-3 text-sm font-semibold text-slate-800 dark:text-slate-100">
                            <input
                                class="text-primary-600 focus:ring-primary-500 h-4 w-4 rounded border-slate-300"
                                data-zakah-input="livestock-grazing"
                                type="checkbox"
                                x-model="livestock.freeGrazing"
                            >
                            <span>{{ arabic_text('ترعى غالب الحول') }}</span>
                        </label>
                    </div>
                    <p
                        class="zakah-result-note"
                        x-show="!livestock.hawlElapsed || !livestock.freeGrazing"
                    >
                        {{ arabic_text('تُعرض الأنصبة عند اكتمال الحول ورعي الأنعام غالب العام.') }}
                    </p>
                    <div class="grid gap-3 md:grid-cols-3">
                        <div class="zakah-result-card">
                            <h2 class="zakah-result-label">{{ arabic_text('زكاة الإبل') }}</h2>
                            <p
                                class="zakah-result-value"
                                x-text="formatSchedule(camelSchedule)"
                            ></p>
                            <p class="zakah-result-note">
                                {{ arabic_text('من 5 إلى 24: شاة عن كل خمس؛ ثم تتدرج أسنان الإبل، وبعد 120 ففي كل 40 بنت لبون وفي كل 50 حقة.') }}
                            </p>
                        </div>
                        <div class="zakah-result-card">
                            <h2 class="zakah-result-label">{{ arabic_text('زكاة البقر') }}</h2>
                            <p
                                class="zakah-result-value"
                                x-text="formatSchedule(cattleSchedule)"
                            ></p>
                            <p class="zakah-result-note">{{ arabic_text('في كل 30 تبيع أو تبيعة، وفي كل 40 مسنة.') }}
                            </p>
                        </div>
                        <div class="zakah-result-card">
                            <h2 class="zakah-result-label">{{ arabic_text('زكاة الغنم') }}</h2>
                            <p
                                class="zakah-result-value"
                                x-text="formatSchedule(sheepSchedule)"
                            ></p>
                            <p class="zakah-result-note">
                                {{ arabic_text('من 40 إلى 120 شاة، ومن 121 إلى 200 شاتان، ثم تتدرج بحسب العدد.') }}</p>
                        </div>
                    </div>
                </section>

                <section
                    class="space-y-4"
                    id="zakah-panel-fitra"
                    role="tabpanel"
                    aria-labelledby="zakah-tab-fitra"
                    x-show="category === 'fitra'"
                >
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('عدد الأشخاص (أنت ومن تعول)') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="fitra-people"
                                type="number"
                                min="1"
                                step="1"
                                inputmode="numeric"
                                x-model.number="fitra.people"
                            >
                        </label>
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('قيمة الصاع الواحد (اختياري للتقدير)') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="fitra-saa-price"
                                type="number"
                                min="0"
                                step="any"
                                inputmode="decimal"
                                x-model.number="fitra.saaPrice"
                            >
                        </label>
                    </div>
                    <div class="zakah-result-card">
                        <p class="zakah-result-label">{{ arabic_text('المقدار صاع من الطعام عن كل شخص.') }}</p>
                        <p class="zakah-due-row mt-3">
                            <span>{{ arabic_text('إجمالي المقدار') }}</span>
                            <strong><span x-text="formatAmount(fitraSaa, 0)"></span> {{ arabic_text('صاع') }}</strong>
                        </p>
                        <p
                            class="zakah-result-note"
                            x-show="fitraValue > 0"
                        >
                            {{ arabic_text('القيمة التقريبية للطعام') }}:
                            <strong><span x-text="formatAmount(fitraValue)"></span> <span
                                    x-show="currencyLabel"
                                    x-text="currencyLabel"
                                ></span></strong>
                        </p>
                        <p class="zakah-result-note mt-2">
                            {{ arabic_text('الأصل إخراج صاع من الطعام، وتقدير القيمة النقدية قد يختلف باختلاف الفتوى المتبعة.') }}
                        </p>
                    </div>
                </section>

                <section
                    class="space-y-4"
                    id="zakah-panel-minerals"
                    role="tabpanel"
                    aria-labelledby="zakah-tab-minerals"
                    x-show="category === 'minerals'"
                >
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('قيمة المعدن المستخرج') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="mineral-value"
                                type="number"
                                min="0"
                                step="any"
                                inputmode="decimal"
                                x-model.number="minerals.value"
                            >
                        </label>
                        <label class="block space-y-1.5">
                            <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                                {{ arabic_text('سعر غرام الفضة لحساب النصاب') }}
                            </span>
                            <input
                                class="zakah-number-input"
                                data-zakah-input="mineral-silver-price"
                                type="number"
                                min="0"
                                step="any"
                                inputmode="decimal"
                                x-model.number="minerals.silverPrice"
                            >
                        </label>
                    </div>
                    <div class="zakah-result-card">
                        <p class="zakah-result-label">
                            {{ arabic_text('النصاب المذكور: خمس أواقٍ، نحو 595 غرامًا من الفضة.') }}
                            <span>{{ arabic_text('قيمة النصاب') }}: <strong
                                    x-text="formatAmount(mineralNisab)"></strong> <span
                                    x-show="currencyLabel"
                                    x-text="currencyLabel"
                                ></span></span>
                        </p>
                        <p class="zakah-due-row mt-3">
                            <span>{{ arabic_text('المقدار الواجب (2.5%)') }}</span>
                            <strong><span x-text="formatAmount(mineralZakah)"></span> <span
                                    x-show="currencyLabel"
                                    x-text="currencyLabel"
                                ></span></strong>
                        </p>
                        <p
                            class="zakah-result-note"
                            x-show="minerals.value > 0 && mineralNisab <= 0"
                        >
                            {{ arabic_text('أدخل سعر غرام الفضة لحساب النصاب.') }}
                        </p>
                        <p
                            class="zakah-result-note"
                            x-show="minerals.value > 0 && mineralNisab > 0 && mineralZakah === 0"
                        >
                            {{ arabic_text('لم تبلغ قيمة المعدن النصاب المحدد.') }}
                        </p>
                    </div>
                </section>

                <section
                    class="space-y-4"
                    id="zakah-panel-rikaz"
                    role="tabpanel"
                    aria-labelledby="zakah-tab-rikaz"
                    x-show="category === 'rikaz'"
                >
                    <label class="block max-w-xl space-y-1.5">
                        <span class="text-primary-900 dark:text-primary-100 text-sm font-semibold">
                            {{ arabic_text('قيمة الركاز') }}
                        </span>
                        <input
                            class="zakah-number-input"
                            data-zakah-input="rikaz-value"
                            type="number"
                            min="0"
                            step="any"
                            inputmode="decimal"
                            x-model.number="rikaz.value"
                        >
                    </label>
                    <div class="zakah-result-card">
                        <p class="zakah-result-label">{{ arabic_text('الواجب في الركاز الخُمس (20%).') }}</p>
                        <p class="zakah-due-row mt-3">
                            <span>{{ arabic_text('المقدار الواجب') }}</span>
                            <strong><span x-text="formatAmount(rikazZakah)"></span> <span
                                    x-show="currencyLabel"
                                    x-text="currencyLabel"
                                ></span></strong>
                        </p>
                    </div>
                </section>
            </div>

            <footer class="border-primary-200/70 dark:border-primary-800/70 border-t px-4 py-3 text-center sm:px-7">
                <a
                    class="text-primary-700 hover:text-primary-900 dark:text-primary-300 dark:hover:text-primary-100 text-xs font-semibold underline underline-offset-4 sm:text-sm"
                    href="https://github.com/GoodM4ven/NATIVE_TALL_muttasiq-dot-com/discussions/96"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    {{ arabic_text('منهج الحساب والمصادر العلمية') }}
                </a>
            </footer>
        </div>
    </section>
</div>

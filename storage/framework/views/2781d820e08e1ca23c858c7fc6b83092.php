
<?php $__env->startSection('title', 'Правила студии — КАДР'); ?>

<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <section class="bg-[#F1F2ED] py-8 sm:py-10 md:py-12">
        <?php if (isset($component)) { $__componentOriginalf79b4dba555e8b4113e3494d784cf4e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf79b4dba555e8b4113e3494d784cf4e9 = $attributes; } ?>
<?php $component = App\View\Components\Container::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Container::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

            <h1 class="mb-8 text-center text-3xl font-semibold text-[#121212] sm:mb-10 sm:text-4xl md:text-[40px]">
                Правила студии
            </h1>

            <div class="mx-auto flex max-w-5xl flex-col gap-5 sm:gap-7 md:gap-8">

                
                <section class="rounded-2xl bg-white p-4 sm:p-6 md:p-8">
                    <h2 class="mb-4 text-center text-xl font-semibold text-[#121212] sm:text-2xl">
                        Условия бронирования
                    </h2>

                    <div class="space-y-3 text-sm leading-relaxed text-[#666] sm:text-base">
                        <p>
                            — Забронировать время можно с 09:00 до 22:00
                            (ВАЖНО! Мы не находимся там постоянно. Приезжаем лишь на предварительную запись).
                        </p>
                        <p>
                            — Минимальное время аренды — час в будни, 2 часа — в выходные.
                        </p>
                    </div>
                </section>

                
                <section class="rounded-2xl bg-white p-4 sm:p-6 md:p-8">
                    <h2 class="mb-4 text-center text-xl font-semibold text-[#121212] sm:text-2xl">
                        Перенос и отмена брони
                    </h2>

                    <div class="space-y-3 text-sm leading-relaxed text-[#666] sm:text-base">
                        <p>
                            — Бесплатная отмена или перенос бронирования не менее чем за 24 часа.
                            Позже указанного времени оплата не возвращается.
                        </p>
                    </div>
                </section>

                
                <section class="rounded-2xl bg-white p-4 sm:p-6 md:p-8">
                    <h2 class="mb-4 text-center text-xl font-semibold text-[#121212] sm:text-2xl">
                        Условия посещения
                    </h2>

                    <div class="space-y-3 text-sm leading-relaxed text-[#666] sm:text-base">
                        <p>
                            — Приходить лучше за 15–20 мин до начала вашей съёмки,
                            этого достаточно, чтобы подготовиться и переодеться, если необходимо.
                        </p>

                        <p>
                            — Просим вас не занимать диван во время вашей брони и освободить его для следующих клиентов.
                            Вещи на диване также не оставляем, а забираем с собой в зал.
                        </p>

                        <p>
                            — Время аренды начинается с момента брони. Опоздание не является причиной
                            сократить стоимость или снимать дольше положенного времени.
                        </p>

                        <p>
                            — Покинуть зал нужно за 15 минут до окончания съёмки для проверки зала администратором.
                            Администратор производит смену между посетителями в этот период, это время общее
                            и предназначено не для фотосессии (фактическое время фотосессии — 1 час).
                        </p>

                        <p>
                            — Место у гримёрного столика предоставляется бесплатно за 30 минут,
                            далее — 200 ₽/час. (Важно! Гримёрное место одно.)
                        </p>
                    </div>
                </section>

                
                <section class="rounded-2xl bg-white p-4 sm:p-6 md:p-8">
                    <h2 class="mb-4 text-center text-xl font-semibold text-[#121212] sm:text-2xl">
                        Правила нахождения в фотостудии
                    </h2>

                    <div class="space-y-3 text-sm leading-relaxed text-[#666] sm:text-base">
                        <p>
                            — Берите сменную ЧИСТУЮ обувь для каждого посетителя обязательно.
                            Она должна быть подготовлена заранее: протереть на месте салфеточками не выйдет —
                            в зал не пустят. В гримёрке-холле и залах фотостудии передвигаться можно исключительно
                            в сменной обуви. Также можно воспользоваться нашими бесплатными тапочками
                            (количество ограничено).
                        </p>

                        <p>
                            — Использование фейерверков, хлопушек, свечей, бенгальских огней и иных элементов,
                            которые могут загрязнить фотостудию, строго запрещено.
                        </p>

                        <p>
                            — Пронос алкоголя и газировки также запрещён. За нарушение администратор вправе
                            прервать вашу фотосъёмку. Стоимость брони в этом случае не возвращается.
                        </p>

                        <p>
                            — Пронос еды и воды в открытой ёмкости в зал строго запрещён.
                        </p>

                        <p>
                            — Торты допускаются, но только по согласованию с администратором и после инструктажа.
                        </p>

                        <p>
                            — Можно перемещать мебель в зале, но все переставленные предметы необходимо вернуть
                            на свои места. Переставляя крупногабаритные предметы, делайте это, не травмируя пол,
                            усилиями двух человек или обратитесь за помощью к нашим администраторам.
                            Перед окончанием съёмки нужно вернуть весь реквизит на место.
                        </p>

                        <p>
                            — С детским реквизитом обращаемся аккуратно: не бьём, не кидаем,
                            используем лишь по назначению — для фотосъёмки.
                        </p>

                        <p>
                            — Детские машинки используем только для фотосъёмки и НЕ КАТАЕМСЯ по залу:
                            резина от колёс оставляет следы на паркете и ламинате.
                            Машинки предназначены для детей не старше 5 лет.
                        </p>

                        <p>
                            — Клиент несёт полную материальную ответственность за причинённый студии ущерб.
                        </p>

                        <p>
                            — Не оставляйте на съёмочной площадке мусор и личный реквизит.
                        </p>

                        <p>
                            — Фотостудия не несёт ответственность за оставленные без присмотра вещи.
                        </p>
                    </div>
                </section>

            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf79b4dba555e8b4113e3494d784cf4e9)): ?>
<?php $attributes = $__attributesOriginalf79b4dba555e8b4113e3494d784cf4e9; ?>
<?php unset($__attributesOriginalf79b4dba555e8b4113e3494d784cf4e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf79b4dba555e8b4113e3494d784cf4e9)): ?>
<?php $component = $__componentOriginalf79b4dba555e8b4113e3494d784cf4e9; ?>
<?php unset($__componentOriginalf79b4dba555e8b4113e3494d784cf4e9); ?>
<?php endif; ?>
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php /**PATH C:\OSPanel\home\kadr-bookings-portfolio\resources\views/pages/rules.blade.php ENDPATH**/ ?>
@extends('layouts.admin')

@section('title')
    خادم جديد
@endsection

@section('content-header')
    <h1>إنشاء خادم<small>إضافة خادم جديد إلى اللوحة.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">الإدارة</a></li>
        <li><a href="{{ route('admin.servers') }}">الخوادم</a></li>
        <li class="active">إنشاء خادم</li>
    </ol>
@endsection

@section('content')
<form action="{{ route('admin.servers.new') }}" method="POST">
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">التفاصيل الأساسية</h3>
                </div>

                <div class="box-body row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="pName">اسم الخادم</label>
                            <input type="text" class="form-control" id="pName" name="name" value="{{ old('name') }}" placeholder="اسم الخادم">
                            <p class="small text-muted no-margin">حدود الأحرف: <code>a-z A-Z 0-9 _ - .</code> و <code>[مسافة]</code>.</p>
                        </div>

                        <div class="form-group">
                            <label for="pUserId">مالك الخادم</label>
                            <select id="pUserId" name="owner_id" class="form-control" style="padding-left:0;"></select>
                            <p class="small text-muted no-margin">عنوان البريد الإلكتروني لمالك الخادم.</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="pDescription" class="control-label">وصف الخادم</label>
                            <textarea id="pDescription" name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                            <p class="text-muted small">وصف مختصر لهذا الخادم.</p>
                        </div>

                        <div class="form-group">
                            <div class="checkbox checkbox-primary no-margin-bottom">
                                <input id="pStartOnCreation" name="start_on_completion" type="checkbox" {{ \Pterodactyl\Helpers\Utilities::checked('start_on_completion', 1) }} />
                                <label for="pStartOnCreation" class="strong">تشغيل الخادم عند التثبيت</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="overlay" id="allocationLoader" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
                <div class="box-header with-border">
                    <h3 class="box-title">إدارة التخصيصات</h3>
                </div>

                <div class="box-body row">
                    <div class="form-group col-sm-4">
                        <label for="pNodeId">العقدة</label>
                        <select name="node_id" id="pNodeId" class="form-control">
                            @foreach($locations as $location)
                                <optgroup label="{{ $location->long }} ({{ $location->short }})">
                                @foreach($location->nodes as $node)

                                <option value="{{ $node->id }}"
                                    @if($location->id === old('location_id')) selected @endif
                                >{{ $node->name }}</option>

                                @endforeach
                                </optgroup>
                            @endforeach
                        </select>

                        <p class="small text-muted no-margin">العقدة التي سيتم نشر هذا الخادم عليها.</p>
                    </div>

                    <div class="form-group col-sm-4">
                        <label for="pAllocation">التخصيص الافتراضي</label>
                        <select id="pAllocation" name="allocation_id" class="form-control"></select>
                        <p class="small text-muted no-margin">التخصيص الرئيسي الذي سيتم تعيينه لهذا الخادم.</p>
                    </div>

                    <div class="form-group col-sm-4">
                        <label for="pAllocationAdditional">تخصيصات إضافية</label>
                        <select id="pAllocationAdditional" name="allocation_additional[]" class="form-control" multiple></select>
                        <p class="small text-muted no-margin">تخصيصات إضافية لتعيينها لهذا الخادم عند الإنشاء.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="overlay" id="allocationLoader" style="display:none;"><i class="fa fa-refresh fa-spin"></i></div>
                <div class="box-header with-border">
                    <h3 class="box-title">حدود ميزات التطبيق</h3>
                </div>

                <div class="box-body row">
                    <div class="form-group col-xs-6">
                        <label for="pDatabaseLimit" class="control-label">حد قواعد البيانات</label>
                        <div>
                            <input type="text" id="pDatabaseLimit" name="database_limit" class="form-control" value="{{ old('database_limit', 0) }}"/>
                        </div>
                        <p class="text-muted small">العدد الإجمالي لقواعد البيانات التي يُسمح للمستخدم بإنشائها لهذا الخادم.</p>
                    </div>
                    <div class="form-group col-xs-6">
                        <label for="pAllocationLimit" class="control-label">حد التخصيصات</label>
                        <div>
                            <input type="text" id="pAllocationLimit" name="allocation_limit" class="form-control" value="{{ old('allocation_limit', 0) }}"/>
                        </div>
                        <p class="text-muted small">العدد الإجمالي للتخصيصات التي يُسمح للمستخدم بإنشائها لهذا الخادم.</p>
                    </div>
                    <div class="form-group col-xs-6">
                        <label for="pBackupLimit" class="control-label">حد النسخ الاحتياطية</label>
                        <div>
                            <input type="text" id="pBackupLimit" name="backup_limit" class="form-control" value="{{ old('backup_limit', 0) }}"/>
                        </div>
                        <p class="text-muted small">العدد الإجمالي للنسخ الاحتياطية التي يمكن إنشاؤها لهذا الخادم.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">إدارة الموارد</h3>
                </div>

                <div class="box-body row">
                    <div class="form-group col-xs-6">
                        <label for="pCPU">حد المعالج</label>

                        <div class="input-group">
                            <input type="text" id="pCPU" name="cpu" class="form-control" value="{{ old('cpu', 0) }}" />
                            <span class="input-group-addon">%</span>
                        </div>

                        <p class="text-muted small">إذا كنت لا ترغب في تحديد استخدام المعالج، عيّن القيمة إلى <code>0</code>. لتحديد قيمة، خذ عدد الخيوط واضربه في 100. على سبيل المثال، في نظام رباعي النوى بدون خيوط معالجة فائقة <code>(4 * 100 = 400)</code> هناك <code>400%</code> متاحة. لتقييد خادم لاستخدام نصف خيط واحد، عيّن القيمة إلى <code>50</code>. للسماح للخادم باستخدام ما يصل إلى خيطين، عيّن القيمة إلى <code>200</code>.<p>
                    </div>

                    <div class="form-group col-xs-6">
                        <label for="pThreads">تثبيت المعالج</label>

                        <div>
                            <input type="text" id="pThreads" name="threads" class="form-control" value="{{ old('threads') }}" />
                        </div>

                        <p class="text-muted small"><strong>متقدم:</strong> أدخل خيوط المعالج المحددة التي يمكن لهذه العملية العمل عليها، أو اتركه فارغاً للسماح بجميع الخيوط. يمكن أن يكون رقماً واحداً، أو قائمة مفصولة بفواصل. مثال: <code>0</code>، <code>0-1,3</code>، أو <code>0,1,3,4</code>.</p>
                    </div>
                </div>

                <div class="box-body row">
                    <div class="form-group col-xs-6">
                        <label for="pMemory">الذاكرة</label>

                        <div class="input-group">
                            <input type="text" id="pMemory" name="memory" class="form-control" value="{{ old('memory') }}" />
                            <span class="input-group-addon">MiB</span>
                        </div>

                        <p class="text-muted small">الحد الأقصى للذاكرة المسموح بها لهذه الحاوية. تعيين هذا إلى <code>0</code> سيسمح بذاكرة غير محدودة في الحاوية.</p>
                    </div>

                    <div class="form-group col-xs-6">
                        <label for="pSwap">مساحة التبديل</label>

                        <div class="input-group">
                            <input type="text" id="pSwap" name="swap" class="form-control" value="{{ old('swap', 0) }}" />
                            <span class="input-group-addon">MiB</span>
                        </div>

                        <p class="text-muted small">تعيين هذا إلى <code>0</code> سيعطل مساحة التبديل على هذا الخادم. تعيين إلى <code>-1</code> سيسمح بمساحة تبديل غير محدودة.</p>
                    </div>
                </div>

                <div class="box-body row">
                    <div class="form-group col-xs-6">
                        <label for="pDisk">مساحة التخزين</label>

                        <div class="input-group">
                            <input type="text" id="pDisk" name="disk" class="form-control" value="{{ old('disk') }}" />
                            <span class="input-group-addon">MiB</span>
                        </div>

                        <p class="text-muted small">لن يُسمح لهذا الخادم بالتشغيل إذا كان يستخدم أكثر من هذه المساحة. إذا تجاوز الخادم هذا الحد أثناء التشغيل، سيتم إيقافه بشكل آمن وقفله حتى تتوفر مساحة كافية. عيّن إلى <code>0</code> للسماح باستخدام غير محدود للقرص.</p>
                    </div>

                    <div class="form-group col-xs-6">
                        <label for="pIO">وزن I/O الكتلي</label>

                        <div>
                            <input type="text" id="pIO" name="io" class="form-control" value="{{ old('io', 500) }}" />
                        </div>

                        <p class="text-muted small"><strong>متقدم</strong>: أداء I/O لهذا الخادم مقارنة بالحاويات <em>قيد التشغيل</em> الأخرى على النظام. يجب أن تكون القيمة بين <code>10</code> و <code>1000</code>. يرجى الاطلاع على <a href="https://docs.docker.com/engine/reference/run/#block-io-bandwidth-blkio-constraint" target="_blank">هذه الوثائق</a> لمزيد من المعلومات حول ذلك.</p>
                    </div>
                    <div class="form-group col-xs-12">
                        <div class="checkbox checkbox-primary no-margin-bottom">
                            <input type="checkbox" id="pOomDisabled" name="oom_disabled" value="0" {{ \Pterodactyl\Helpers\Utilities::checked('oom_disabled', 0) }} />
                            <label for="pOomDisabled" class="strong">تمكين قاتل OOM</label>
                        </div>

                        <p class="small text-muted no-margin">ينهي الخادم إذا تجاوز حدود الذاكرة. قد يؤدي تمكين قاتل OOM إلى خروج عمليات الخادم بشكل غير متوقع.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">تكوين العش</h3>
                </div>

                <div class="box-body row">
                    <div class="form-group col-xs-12">
                        <label for="pNestId">العش</label>

                        <select id="pNestId" name="nest_id" class="form-control">
                            @foreach($nests as $nest)
                                <option value="{{ $nest->id }}"
                                    @if($nest->id === old('nest_id'))
                                        selected="selected"
                                    @endif
                                >{{ $nest->name }}</option>
                            @endforeach
                        </select>

                        <p class="small text-muted no-margin">حدد العش الذي سيتم تجميع هذا الخادم تحته.</p>
                    </div>

                    <div class="form-group col-xs-12">
                        <label for="pEggId">البيضة</label>
                        <select id="pEggId" name="egg_id" class="form-control"></select>
                        <p class="small text-muted no-margin">حدد البيضة التي ستحدد كيفية عمل هذا الخادم.</p>
                    </div>
                    <div class="form-group col-xs-12">
                        <div class="checkbox checkbox-primary no-margin-bottom">
                            <input type="checkbox" id="pSkipScripting" name="skip_scripts" value="1" {{ \Pterodactyl\Helpers\Utilities::checked('skip_scripts', 0) }} />
                            <label for="pSkipScripting" class="strong">تخطي سكريبت تثبيت البيضة</label>
                        </div>

                        <p class="small text-muted no-margin">إذا كانت البيضة المحددة تحتوي على سكريبت تثبيت مرفق بها، فسيتم تشغيل السكريبت أثناء التثبيت. إذا كنت ترغب في تخطي هذه الخطوة، حدد هذا المربع.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">تكوين Docker</h3>
                </div>

                <div class="box-body row">
                    <div class="form-group col-xs-12">
                        <label for="pDefaultContainer">صورة Docker</label>
                        <select id="pDefaultContainer" name="image" class="form-control"></select>
                        <input id="pDefaultContainerCustom" name="custom_image" value="{{ old('custom_image') }}" class="form-control" placeholder="أو أدخل صورة مخصصة..." style="margin-top:1rem"/>
                        <p class="small text-muted no-margin">هذه هي صورة Docker الافتراضية التي سيتم استخدامها لتشغيل هذا الخادم. حدد صورة من القائمة المنسدلة أعلاه، أو أدخل صورة مخصصة في حقل النص أعلاه.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">تكوين بدء التشغيل</h3>
                </div>

                <div class="box-body row">
                    <div class="form-group col-xs-12">
                        <label for="pStartup">أمر بدء التشغيل</label>
                        <input type="text" id="pStartup" name="startup" value="{{ old('startup') }}" class="form-control" />
                        <p class="small text-muted no-margin">البدائل التالية متاحة لأمر بدء التشغيل: <code>@{{SERVER_MEMORY}}</code>، <code>@{{SERVER_IP}}</code>، و <code>@{{SERVER_PORT}}</code>. سيتم استبدالها بالذاكرة المخصصة وعنوان IP الخادم ومنفذ الخادم على التوالي.</p>
                    </div>
                </div>

                <div class="box-header with-border" style="margin-top:-10px;">
                    <h3 class="box-title">متغيرات الخدمة</h3>
                </div>

                <div class="box-body row" id="appendVariablesTo"></div>

                <div class="box-footer">
                    {!! csrf_field() !!}
                    <input type="submit" class="btn btn-success pull-right" value="إنشاء خادم" />
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@section('footer-scripts')
    @parent
    {!! Theme::js('vendor/lodash/lodash.js') !!}

    <script type="application/javascript">
        // الاحتفاظ بـ 'متغيرات الخدمة'
        function serviceVariablesUpdated(eggId, ids) {
            @if (old('egg_id'))
                // تحقق من تطابق معرف البيضة.
                if (eggId != '{{ old('egg_id') }}') {
                    return;
                }

                @if (old('environment'))
                    @foreach (old('environment') as $key => $value)
                        $('#' + ids['{{ $key }}']).val('{{ $value }}');
                    @endforeach
                @endif
            @endif
            @if(old('image'))
                $('#pDefaultContainer').val('{{ old('image') }}');
            @endif
        }
        // نهاية الاحتفاظ بـ 'متغيرات الخدمة'
    </script>

    {!! Theme::js('js/admin/new-server.js?v=20261221') !!}

    <script type="application/javascript">
        $(document).ready(function() {
            // الاحتفاظ بـ 'مالك الخادم' select2
            @if (old('owner_id'))
                $.ajax({
                    url: '/admin/users/accounts.json?user_id={{ old('owner_id') }}',
                    dataType: 'json',
                }).then(function (data) {
                    initUserIdSelect([ data ]);
                });
            @else
                initUserIdSelect();
            @endif
            // نهاية الاحتفاظ بـ 'مالك الخادم' select2

            // الاحتفاظ بـ 'العقدة' select2
            @if (old('node_id'))
                $('#pNodeId').val('{{ old('node_id') }}').change();

                // الاحتفاظ بـ 'التخصيص الافتراضي' select2
                @if (old('allocation_id'))
                    $('#pAllocation').val('{{ old('allocation_id') }}').change();
                @endif
                // نهاية الاحتفاظ بـ 'التخصيص الافتراضي' select2

                // الاحتفاظ بـ 'التخصيصات الإضافية' select2
                @if (old('allocation_additional'))
                    const additional_allocations = [];

                    @for ($i = 0; $i < count(old('allocation_additional')); $i++)
                        additional_allocations.push('{{ old('allocation_additional.'.$i)}}');
                    @endfor

                    $('#pAllocationAdditional').val(additional_allocations).change();
                @endif
                // نهاية الاحتفاظ بـ 'التخصيصات الإضافية' select2
            @endif
            // نهاية الاحتفاظ بـ 'العقدة' select2

            // الاحتفاظ بـ 'العش' select2
            @if (old('nest_id'))
                $('#pNestId').val('{{ old('nest_id') }}').change();

                // الاحتفاظ بـ 'البيضة' select2
                @if (old('egg_id'))
                    $('#pEggId').val('{{ old('egg_id') }}').change();
                @endif
                // نهاية الاحتفاظ بـ 'البيضة' select2
            @endif
            // نهاية الاحتفاظ بـ 'العش' select2
        });
    </script>
@endsection
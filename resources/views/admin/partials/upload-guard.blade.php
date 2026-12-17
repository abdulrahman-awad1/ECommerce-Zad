{{--
    فحص الصور قبل الرفع (في المتصفح):
    بيعرض عدد وحجم الصور المختارة، وبيمنع الإرسال لو صورة أكبر من الحد أو المجموع أكبر من حد السيرفر،
    عشان الأدمن ما يستناش رفع طويل وفي الآخر يفشل.
--}}
@php
    $toBytes = function ($value) {
        $value = trim((string) $value);
        $unit = strtolower(substr($value, -1));
        $num = (float) $value;
        return (int) match ($unit) { 'g' => $num * 1024 ** 3, 'm' => $num * 1024 ** 2, 'k' => $num * 1024, default => $num };
    };
    $guard = [
        'maxFile'  => config('images.max_upload_kb') * 1024,
        'maxFiles' => config('images.max_files'),
        'maxPost'  => $toBytes(ini_get('post_max_size')) ?: PHP_INT_MAX,
        'maxPhp'   => $toBytes(ini_get('upload_max_filesize')) ?: PHP_INT_MAX,
    ];
@endphp
<style>
    .upload-guard { margin-top: 10px; padding: 10px 14px; border-radius: 8px; font-size: .9em; line-height: 1.7; display: none; }
    .upload-guard.is-ok { display: block; background: #eef8f1; color: #23683f; }
    .upload-guard.is-error { display: block; background: #fdeceb; color: #b3261e; }
</style>
<script>
    (function () {
        const limits = @json($guard);
        const mb = (b) => (b / 1024 / 1024).toFixed(1) + ' ميجا';

        document.querySelectorAll('input[type=file][name="images[]"]').forEach((input) => {
            const box = document.createElement('div');
            box.className = 'upload-guard';
            (input.closest('.form-group') || input.parentElement).appendChild(box);
            const form = input.form;

            const check = () => {
                const files = Array.from(input.files || []);
                const total = files.reduce((sum, f) => sum + f.size, 0);
                const perFile = Math.min(limits.maxFile, limits.maxPhp);
                const errors = [];

                if (files.length > limits.maxFiles) errors.push(`أقصى عدد صور في المرة الواحدة ${limits.maxFiles}.`);
                files.filter((f) => f.size > perFile).forEach((f) => errors.push(`الصورة "${f.name}" حجمها ${mb(f.size)}، والحد الأقصى ${mb(perFile)}.`));
                if (total > limits.maxPost) errors.push(`إجمالي الصور ${mb(total)}، والسيرفر بيقبل لحد ${mb(limits.maxPost)} في المرة الواحدة. ارفعهم على دفعتين.`);

                box.className = 'upload-guard' + (files.length ? (errors.length ? ' is-error' : ' is-ok') : '');
                box.innerHTML = errors.length
                    ? errors.join('<br>')
                    : (files.length ? `✓ ${files.length} صورة (${mb(total)}) — هتتضغط تلقائياً بعد الرفع.` : '');
                return errors.length === 0;
            };

            input.addEventListener('change', check);
            form && form.addEventListener('submit', (e) => {
                if (!check()) { e.preventDefault(); box.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
            });
        });
    })();
</script>

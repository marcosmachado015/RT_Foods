<script>
    // Máscaras simples: data-mask="phone" | "document" (CPF ou CNPJ) | "cpf"
    (function () {
        const onlyDigits = v => v.replace(/\D/g, '');

        const masks = {
            phone(v) {
                v = onlyDigits(v).slice(0, 11);
                if (v.length <= 10) {
                    return v.replace(/^(\d{0,2})(\d{0,4})(\d{0,4}).*/, (m, a, b, c) =>
                        (a ? `(${a}` : '') + (a.length === 2 ? ') ' : '') + b + (c ? `-${c}` : ''));
                }
                return v.replace(/^(\d{2})(\d{5})(\d{0,4}).*/, '($1) $2-$3');
            },
            cpf(v) {
                v = onlyDigits(v).slice(0, 11);
                return v.replace(/(\d{3})(\d)/, '$1.$2')
                        .replace(/(\d{3})(\d)/, '$1.$2')
                        .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            },
            document(v) {
                const d = onlyDigits(v);
                if (d.length <= 11) return masks.cpf(d);
                return d.slice(0, 14)
                        .replace(/^(\d{2})(\d)/, '$1.$2')
                        .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
                        .replace(/\.(\d{3})(\d)/, '.$1/$2')
                        .replace(/(\d{4})(\d)/, '$1-$2');
            },
        };

        document.querySelectorAll('[data-mask]').forEach(function (input) {
            const apply = () => { input.value = masks[input.dataset.mask](input.value); };
            input.addEventListener('input', apply);
            if (input.value) apply();
        });
    })();
</script>

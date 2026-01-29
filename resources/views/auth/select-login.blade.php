<x-guest-layout>

    <div style="
        display: flex;
        justify-content: center;
        align-items: center;
        height: 80vh;
    ">

        <div class="card shadow" style="width: 380px; border-radius: 12px;">

            <div class="card-header text-center"
                style="background: #d4af37; color: white; font-size: 20px; font-weight: bold; border-radius: 12px 12px 0 0;">
                اختر نوع تسجيل الدخول
            </div>

            <div class="card-body text-center" style="padding: 30px;">

                <a href="/login-existing"
                    class="btn btn-primary"
                    style="width: 100%; padding: 12px; font-size: 18px; margin-bottom: 15px;">
                    تسجيل دخول
                </a>

                <a href="/login-new"
                    class="btn btn-success"
                    style="width: 100%; padding: 12px; font-size: 18px;">
                    تسجيل دخول جديد
                </a>

            </div>

        </div>

    </div>

</x-guest-layout>
    
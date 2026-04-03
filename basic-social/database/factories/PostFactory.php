<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $contents = [
            'Bugün harika bir gün geçirdim, herkese iyi günler!',
            'Laravel ile proje geliştirmek gerçekten keyifli.',
            'Sabah kahvemi içerken güneşin doğuşunu izledim.',
            'Yeni bir şeyler öğrenmek asla bıkmadığım bir aktivite.',
            'Bugün 10 km koştum, harika hissediyorum!',
            'Açık kaynak projelere katkı sağlamak çok değerli.',
            'Docker ile geliştirme ortamı kurmak artık çok kolay.',
            'Müzik dinlerken kod yazmak verimliliğimi artırıyor.',
            'Yeni bir kitap bitirdim, harika bir deneyimdi.',
            'Ekip çalışması her zaman tek başına çalışmaktan iyidir.',
            'Bugün yeni bir teknoloji keşfettim, çok heyecanlıyım.',
            'Gece programlama seansı başarıyla tamamlandı!',
            'Hata ayıklama bazen meditasyon gibi geliyor insana.',
            'Temiz kod yazmak bir sanattır.',
            'Kullanıcı deneyimini her zaman ön planda tutmak gerekiyor.',
            'Versiyon kontrolü olmadan yazılım geliştirmek düşünülemez.',
            'Bugün bir arkadaşıma kod öğrettim, çok mutluyum.',
            'Test yazmanın önemini geç anladım ama şimdi vazgeçemiyorum.',
            'Refactoring yapmak kodu temizlemek gibi hissettiriyor.',
            'Performans optimizasyonu bulmacalar çözmek gibi eğlenceli.',
            'Yeni bir framework denedim, ilk izlenimim oldukça olumlu.',
            'Belgeleme yazmak bazen koddan daha zor oluyor.',
            'Community desteği olmadan hiçbir proje bu kadar ileri gidemezdi.',
            'Bir bug saatlerce uğraştırdı ama sonunda çözdüm!',
            'Pair programming deneyimi inanılmaz öğretici oldu.',
            'Agile metodoloji ile çalışmak çok daha verimli.',
            'Bugün ilk açık kaynak PR\'ımı gönderdim, heyecanlıyım!',
            'Kod review süreci öğrenmenin en etkili yollarından biri.',
            'Sürekli öğrenmek yazılımcının en temel becerisi.',
            'Başarısızlık da birer öğrenme fırsatıdır.',
            'Küçük adımlarla büyük projeler inşa edilir.',
            'Bugün güzel bir UI tasarladım, paylaşmak istedim.',
            'REST API tasarımı incelik isteyen bir iş.',
            'Veritabanı optimizasyonu önemli ama ihmal edilen bir konu.',
            'Güvenlik açıklarına karşı her zaman tetikte olmak gerekiyor.',
            'Mobil öncelikli tasarım artık bir zorunluluk.',
            'Microservice mi, monolitik mi? Her ikisinin de yeri var.',
            'CI/CD pipeline kurmak hayat kurtarır.',
            'Kod kalitesini artırmak sürekli bir çaba ister.',
            'Bugün takımımla harika bir sprint tamamladık!',
        ];

        return [
            'user_id' => User::inRandomOrder()->first()?->id ?? 1,
            'content' => fake()->randomElement($contents),
        ];
    }
}

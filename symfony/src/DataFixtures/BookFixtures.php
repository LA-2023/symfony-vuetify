<?php

declare(strict_types=1);

namespace App\DataFixtures;


use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;use Doctrine\Persistence\ObjectManager;

final class BookFixtures extends Fixture
{


    public function load(ObjectManager $manager): void
    {
        $blueBook = new Book(
            'Eric Evans',
            'Domain-Driven Design: Tackling Complexity in the Heart of Software',
            'Domain-Driven Design fills that need. This is not a book about specific technologies. It offers readers a systematic approach to domain-driven design, presenting an extensive set of design best practices, experience-based techniques, and fundamental principles that facilitate the development of software projects facing complex domains. Intertwining design and development practice, this book incorporates numerous examples based on actual projects to illustrate the application of domain-driven design to real-world software development',
            'https://m.media-amazon.com/images/I/81ykBjVaUjL._SL1500_.jpg'
        );

        $manager->persist($blueBook);


        $orangeBook = new Book(
            author: 'Eric Evans',
            title: 'Domain-Driven Design Reference: Definitions and Pattern Summaries',
            description: 'Domain-Driven Design (DDD) is an approach to software development for complex businesses and other domains. DDD tackles that complexity by focusing the team\'s attention on knowledge of the domain, picking apart the most tricky, intricate problems with models, and shaping the software around those models. Easier said than done! The techniques of DDD help us approach this systematically.',
            coverUrl: 'https://m.media-amazon.com/images/I/71LBISmSh-L._SL1360_.jpg'
        );


        $manager->persist($orangeBook);

        $redBook = new Book(
            'Vaughn Vernon',
            'Implementing Domain-Driven Design',
            'Succeed with Domain-Driven Design (DDD), today\'s best-practice framework and common language for making design decisions that accelerate projects, keeping them on track while smoothly incorporating inevitable change. Vaughn Vernon\'s Implementing Domain-Driven Design builds on Eric Evans\' seminal Domain-Driven Design , helping practitioners flatten the DDD learning curve, identify their best opportunities to apply DDD, and overcome common implementation pitfalls',
            'https://m.media-amazon.com/images/I/818NkFvZy4L._SL1500_.jpg'
        );

        $manager->persist($redBook);

        $manager->flush();
    }
}

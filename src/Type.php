<?php

/**
 * This file is part of the ua-browser-type package.
 *
 * Copyright (c) 2015-2027, Thomas Mueller <mimmi20@live.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace UaBrowserType;

use Override;

use function mb_strtolower;

enum Type: string implements TypeInterface
{
    case Application = 'application';

    case Bot = 'bot';

    case BotSyndicationReader = 'bot-syndication-reader';

    case BotTrancoder = 'bot-trancoder';

    case Browser = 'browser';

    case Crawler = 'crawler';

    case DownloadManager = 'download-managers';

    case EmailClient = 'email-client';

    case FeedReader = 'feed-reader';

    case Library = 'library';

    case LinkChecker = 'link-checker';

    case MobileApplication = 'mobile-application';

    case MultimediaPlayer = 'multimedia-player';

    case OfflineBrowser = 'offline-browser';

    case Pim = 'pim';

    case SearchBot = 'search-bot';

    case SearchEngine = 'search-engine';

    case SecurityChecker = 'security-checker';

    case SecuritySearchBot = 'security-search-bot';

    case SeoAnalytics = 'seo-analytics';

    case ServiceAgent = 'service-agent';

    case SiteMonitor = 'site-monitor';

    case SocialMediaAgent = 'social-media-agent';

    case Tool = 'tool';

    case Transcoder = 'transcoder';

    case UseragentAnonymizer = 'useragent-anonymizer';

    case Validator = 'validator';

    case WapBrowser = 'wap-browser';

    case Unknown = 'unknown';

    case AiAssistant = 'AI Assistant';

    case AiAgent = 'AI Agent';

    case AiSearchCrawler = 'AI Search Crawler';

    case AiDataScraper = 'AI Data Scraper';

    /**
     * @throws void
     *
     * @api
     */
    public static function fromName(string | null $name): self
    {
        if ($name === null) {
            return self::Unknown;
        }

        return match (mb_strtolower($name)) {
            'application', 'inapp', 'app' => self::Application,
            'bot', 'fetcher', 'robot', 'bot/crawler' => self::Bot,
            'botsyndicationreader', 'bot-syndication-reader' => self::BotSyndicationReader,
            'bottrancoder', 'bot-trancoder' => self::BotTrancoder,
            'browser', 'browser:text', 'mobile', 'mobile browser' => self::Browser,
            'crawler' => self::Crawler,
            'downloadmanager', 'download-managers', 'download manager', 'app:download' => self::DownloadManager,
            'emailclient', 'email-client', 'email client', 'email', 'app:email' => self::EmailClient,
            'feedreader', 'feed-reader', 'feed reader', 'app:feedreader', 'rss reader', 'feed fetcher', 'feed parser' => self::FeedReader,
            'library' => self::Library,
            'linkchecker', 'link-checker', 'link checker' => self::LinkChecker,
            'mobileapplication', 'mobile-application', 'mobile application', 'mobile app' => self::MobileApplication,
            'multimediaplayer', 'multimedia-player', 'multimedia player', 'app:mediaplayer', 'mediaplayer' => self::MultimediaPlayer,
            'offlinebrowser', 'offline-browser', 'offline browser', 'read-it-later service' => self::OfflineBrowser,
            'pim', 'personal information manager' => self::Pim,
            'searchbot', 'search-bot', 'search bot' => self::SearchBot,
            'searchengine', 'search-engine', 'search engine' => self::SearchEngine,
            'securitychecker', 'security-checker', 'security checker' => self::SecurityChecker,
            'securitysearchbot', 'security-search-bot', 'security search bot' => self::SecuritySearchBot,
            'seoanalytics', 'seo-analytics', 'seo & analytics' => self::SeoAnalytics,
            'serviceagent', 'service-agent', 'service agent', 'service bot' => self::ServiceAgent,
            'sitemonitor', 'site-monitor', 'site monitor', 'network monitor' => self::SiteMonitor,
            'socialmediaagent', 'social-media-agent', 'social media agent' => self::SocialMediaAgent,
            'tool', 'cli', 'search tools', 'benchmark' => self::Tool,
            'transcoder' => self::Transcoder,
            'useragentanonymizer', 'useragent-anonymizer', 'useragent anonymizer' => self::UseragentAnonymizer,
            'validator' => self::Validator,
            'wapbrowser', 'wap-browser', 'wap browser' => self::WapBrowser,
            'aiassistant', 'ai assistant', 'ai-assistant' => self::AiAssistant,
            'aiagent', 'ai agent', 'ai-crawler' => self::AiAgent,
            'aisearchcrawler', 'ai search crawler', 'ai-search' => self::AiSearchCrawler,
            'aidatascraper', 'ai data scraper' => self::AiDataScraper,
            default => self::Unknown,
        };
    }

    /**
     * Returns the type name of the browser
     *
     * @throws void
     */
    #[Override]
    public function getType(): string
    {
        return $this->value;
    }

    /**
     * Returns the name of the type
     *
     * @throws void
     */
    #[Override]
    public function getName(): string
    {
        return match ($this) {
            self::DownloadManager => 'Download Manager',
            self::EmailClient => 'Email Client',
            self::FeedReader => 'Feed Reader',
            self::LinkChecker => 'Link Checker',
            self::MobileApplication => 'Mobile Application',
            self::MultimediaPlayer => 'Multimedia Player',
            self::OfflineBrowser => 'Offline Browser',
            self::Pim => 'Personal Information Manager',
            self::SearchBot => 'Search Bot',
            self::SearchEngine => 'Search Engine',
            self::SecurityChecker => 'Security Checker',
            self::SecuritySearchBot => 'Security Search Bot',
            self::SeoAnalytics => 'SEO & Analytics',
            self::ServiceAgent => 'Service Agent',
            self::SiteMonitor => 'Site Monitor',
            self::SocialMediaAgent => 'Social Media Agent',
            self::UseragentAnonymizer => 'Useragent Anonymizer',
            self::WapBrowser => 'Wap Browser',
            self::AiAgent => 'AI Agent',
            self::AiAssistant => 'AI Assistant',
            self::AiSearchCrawler => 'AI Search Crawler',
            self::AiDataScraper => 'AI Data Scraper',
            default => $this->name,
        };
    }

    /**
     * Returns True, if the Browser is a Bot
     *
     * @throws void
     */
    #[Override]
    public function isBot(): bool
    {
        return match ($this) {
            self::Bot, self::BotSyndicationReader, self::BotTrancoder, self::Crawler, self::DownloadManager, self::LinkChecker, self::SearchBot, self::SearchEngine, self::SecurityChecker, self::SecuritySearchBot, self::SeoAnalytics, self::ServiceAgent, self::SiteMonitor, self::SocialMediaAgent, self::Tool, self::UseragentAnonymizer, self::AiAssistant, self::AiAgent, self::AiSearchCrawler, self::AiDataScraper => true,
            default => false,
        };
    }

    /**
     * Returns True, if the Browser is a Syndication Reader
     *
     * @throws void
     */
    #[Override]
    public function isSyndicationReader(): bool
    {
        return match ($this) {
            self::FeedReader, self::BotSyndicationReader => true,
            default => false,
        };
    }

    /**
     * Returns True, if the Browser uses a transcoding webservice
     *
     * @throws void
     */
    #[Override]
    public function isTranscoder(): bool
    {
        return match ($this) {
            self::Transcoder, self::BotTrancoder => true,
            default => false,
        };
    }
}

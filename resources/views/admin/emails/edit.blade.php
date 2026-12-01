@extends('layouts.admin')

@section('title', 'Edit Template — ' . $meta['title'])
@section('header_title', 'Email Template Editor Studio')
@section('header_subtitle', 'Live visual preview, HTML/Blade source code editing, and sample dispatch')

@section('content')
<div class="space-y-6">

    <!-- Top Navigation & Action Header -->
    <div class="bg-white p-4 sm:p-7 rounded-3xl border border-[#EDE4D3] shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-xs text-[#7A6E5F]">
                <a href="{{ route('admin.email-templates.index') }}" class="hover:text-[#1A2C24] transition font-medium flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Email Templates</span>
                </a>
                <span>/</span>
                <span class="text-[#1A2C24] font-semibold">{{ $meta['title'] }}</span>
            </div>
            <div class="flex items-center gap-3 pt-1">
                <h2 class="font-serif font-bold text-xl sm:text-2xl text-[#1A2C24]">{{ $meta['title'] }}</h2>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ str_contains($meta['audience'], 'Admin') ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-900' }}">
                    {{ $meta['audience'] }}
                </span>
            </div>
            <p class="text-xs text-[#7A6E5F]">{{ $meta['description'] }}</p>
        </div>

        <!-- Quick Switcher & Actions (Mobile Responsive) -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
            <!-- Switch Template Dropdown -->
            <select onchange="window.location.href=this.value" class="w-full sm:w-auto px-3 py-2 rounded-xl border border-[#EDE4D3] text-xs bg-[#FAF7F2] text-[#1A2C24] font-medium focus:outline-none focus:border-[#C5A880]">
                @foreach($templates as $k => $t)
                    <option value="{{ route('admin.email-templates.edit', $k) }}" {{ $k === $template ? 'selected' : '' }}>
                        {{ $t['title'] }}
                    </option>
                @endforeach
            </select>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <!-- Reset to Default Button -->
                <form action="{{ route('admin.email-templates.reset', $template) }}" method="POST" class="flex-1 sm:flex-initial" onsubmit="return confirm('Reset this template back to original sanctuary default code? Any custom code edits will be replaced.');">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 rounded-xl border border-rose-200 text-rose-700 bg-rose-50 text-xs font-semibold hover:bg-rose-100 transition text-center whitespace-nowrap">
                        Reset Default
                    </button>
                </form>

                <!-- Open Raw Preview in New Window -->
                <a href="{{ $previewUrl }}" target="_blank" class="flex-1 sm:flex-initial px-3 py-2 rounded-xl border border-[#EDE4D3] text-[#1A2C24] text-xs font-semibold hover:bg-[#FAF7F2] transition flex items-center justify-center gap-1.5 whitespace-nowrap" title="Open full raw HTML in browser tab">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>External Tab</span>
                </a>

                <!-- Save Changes Primary Button -->
                <button type="button" onclick="document.getElementById('email-code-form').submit();" class="flex-1 sm:flex-initial px-5 py-2 rounded-xl bg-[#1A2C24] text-[#FAF7F2] text-xs font-bold uppercase tracking-wider hover:bg-[#233A30] transition shadow-md flex items-center justify-center gap-1.5 whitespace-nowrap">
                    <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>Save Code</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mode Tabs & Quick Send Sample Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-[#EDE4D3] pb-3">
        <!-- Tab Buttons (Horizontally scrollable on mobile without cutting off) -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 max-w-full -mx-1 px-1">
            <button type="button" id="tab-btn-preview" onclick="switchView('preview')" class="view-tab-btn active shrink-0 whitespace-nowrap px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition bg-[#1A2C24] text-white">
                Live Preview
            </button>
            <button type="button" id="tab-btn-code" onclick="switchView('code')" class="view-tab-btn shrink-0 whitespace-nowrap px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition bg-white text-[#7A6E5F] border border-[#EDE4D3] hover:text-[#1A2C24]">
                Source Code Editor
            </button>
            <button type="button" id="tab-btn-split" onclick="switchView('split')" class="view-tab-btn shrink-0 whitespace-nowrap px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition bg-white text-[#7A6E5F] border border-[#EDE4D3] hover:text-[#1A2C24] hidden xl:inline-block">
                Side-by-Side Split
            </button>
            <button type="button" id="tab-btn-vars" onclick="switchView('vars')" class="view-tab-btn shrink-0 whitespace-nowrap px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-wider transition bg-white text-[#7A6E5F] border border-[#EDE4D3] hover:text-[#1A2C24]">
                Available Tags
            </button>
        </div>

        <!-- Send Test Dispatch Quick Inline -->
        <form action="{{ route('admin.email-templates.send-sample', $template) }}" method="POST" class="flex items-center gap-2 w-full md:w-auto">
            @csrf
            <input type="email" name="sample_email" required value="{{ auth()->user()->email ?? 'admin@sumisbeautyworld.com' }}"
                   placeholder="send-sample-to@email.com"
                   class="px-3.5 py-1.5 rounded-xl border border-[#EDE4D3] text-xs bg-white focus:outline-none focus:border-[#C5A880] flex-1 md:w-56">
            <button type="submit" class="px-4 py-1.5 rounded-xl bg-[#FAF7F2] border border-[#EDE4D3] hover:bg-[#C5A880] hover:text-[#1A2C24] text-[#1A2C24] text-xs font-semibold uppercase tracking-wider transition shrink-0 whitespace-nowrap">
                Send Sample
            </button>
        </form>
    </div>

    <!-- 1. LIVE PREVIEW PANE -->
    <div id="pane-preview" class="view-pane space-y-4">
        <!-- Viewport Size Controls & Zoom Bar (Fully Responsive) -->
        <div class="bg-white p-3 sm:p-3.5 rounded-2xl border border-[#EDE4D3] shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-3">
            <!-- Canvas Width Selector (Scrollable horizontally on mobile) -->
            <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto pb-1 md:pb-0 max-w-full -mx-1 px-1">
                <span class="text-xs text-[#7A6E5F] font-semibold uppercase tracking-wider shrink-0">Canvas:</span>
                <button type="button" onclick="setPreviewWidth('100%', this)" class="viewport-btn active shrink-0 px-2.5 sm:px-3 py-1.5 text-xs rounded-xl border border-[#EDE4D3] bg-[#1A2C24] text-white font-medium transition">
                    Desktop (100%)
                </button>
                <button type="button" onclick="setPreviewWidth('820px', this)" class="viewport-btn shrink-0 px-2.5 sm:px-3 py-1.5 text-xs rounded-xl border border-[#EDE4D3] bg-white text-[#7A6E5F] font-medium hover:bg-[#FAF7F2] transition">
                    Large (820px)
                </button>
                <button type="button" onclick="setPreviewWidth('640px', this)" class="viewport-btn shrink-0 px-2.5 sm:px-3 py-1.5 text-xs rounded-xl border border-[#EDE4D3] bg-white text-[#7A6E5F] font-medium hover:bg-[#FAF7F2] transition">
                    Email (640px)
                </button>
                <button type="button" onclick="setPreviewWidth('390px', this)" class="viewport-btn shrink-0 px-2.5 sm:px-3 py-1.5 text-xs rounded-xl border border-[#EDE4D3] bg-white text-[#7A6E5F] font-medium hover:bg-[#FAF7F2] transition">
                    Phone (390px)
                </button>
            </div>

            <!-- Zoom & Fullscreen Controls -->
            <div class="flex items-center justify-between md:justify-end gap-2 pt-2 md:pt-0 border-t md:border-t-0 border-[#EDE4D3]/70">
                <div class="flex items-center gap-1">
                    <span class="text-xs text-[#7A6E5F] font-semibold uppercase tracking-wider">Zoom:</span>
                    <button type="button" onclick="setPreviewZoom(1, this)" class="zoom-btn active px-2 py-1 text-xs rounded-lg border border-[#EDE4D3] bg-[#1A2C24] text-white font-medium transition">100%</button>
                    <button type="button" onclick="setPreviewZoom(1.15, this)" class="zoom-btn px-2 py-1 text-xs rounded-lg border border-[#EDE4D3] bg-white text-[#7A6E5F] font-medium hover:bg-[#FAF7F2] transition">115%</button>
                    <button type="button" onclick="setPreviewZoom(1.3, this)" class="zoom-btn px-2 py-1 text-xs rounded-lg border border-[#EDE4D3] bg-white text-[#7A6E5F] font-medium hover:bg-[#FAF7F2] transition">130%</button>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="openFullscreenPreview()" class="px-2.5 sm:px-3 py-1.5 text-xs rounded-xl border border-[#C5A880] bg-[#FAF7F2] text-[#1A2C24] font-semibold hover:bg-[#C5A880] hover:text-white transition flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                        <span>Fullscreen</span>
                    </button>
                    <button type="button" onclick="reloadIframe()" class="p-1.5 sm:px-3 sm:py-1.5 text-xs rounded-xl border border-[#EDE4D3] bg-white text-[#7A6E5F] hover:text-[#1A2C24] hover:bg-[#FAF7F2] transition flex items-center gap-1" title="Reload iframe">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span class="hidden sm:inline">Reload</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Iframe Canvas Frame (Adaptive Padding & Auto-Height) -->
        <div class="bg-[#ECE7DF] p-1.5 sm:p-5 rounded-3xl border border-[#EDE4D3] flex justify-center overflow-x-auto shadow-inner" style="min-height: 900px;">
            <div id="preview-frame-container" class="w-full transition-all duration-300 flex justify-center" style="max-width: 100%; transform-origin: top center;">
                <iframe id="preview-iframe"
                        src="{{ $previewUrl }}"
                        onload="autoResizeIframe(this)"
                        class="w-full rounded-2xl bg-white shadow-2xl border border-[#EDE4D3]"
                        style="width: 100%; min-height: 950px; height: 1100px; border: none; display: block;"
                        frameborder="0"></iframe>
            </div>
        </div>
    </div>

    <!-- 2. SOURCE CODE EDITOR PANE -->
    <div id="pane-code" class="view-pane hidden space-y-4">
        <form id="email-code-form" action="{{ route('admin.email-templates.update', $template) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Editor Box with guaranteed dark background and high contrast -->
            <div id="code-editor-box"
                 style="background-color: #0E1A14 !important; border: 1px solid rgba(197, 168, 128, 0.4); border-radius: 24px; overflow: hidden; box-shadow: 0 20px 45px rgba(0,0,0,0.25);">
                
                <!-- Editor Top Header / Tool Ribbon (Mobile Responsive) -->
                <div id="code-editor-header"
                     style="background-color: #15261E !important; border-bottom: 1px solid rgba(197, 168, 128, 0.25); padding: 12px 16px; display: flex; flex-direction: column; gap: 10px;">
                    
                    <!-- Top Row: Dots, Filename & Chars -->
                    <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: #EF4444;"></span>
                            <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: #F59E0B;"></span>
                            <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: #10B981;"></span>
                            <span style="margin-left: 6px; font-family: monospace; font-size: 13px; font-weight: 700; color: #D4AF37;">{{ $meta['file'] }}</span>
                            <span style="font-size: 11px; color: #A89F91; margin-left: 4px;" class="hidden sm:inline">(Blade/HTML)</span>
                        </div>
                        <span id="char-counter" style="font-size: 11px; color: #A89F91; font-family: monospace;">Chars: {{ strlen($codeContent) }}</span>
                    </div>

                    <!-- Bottom Controls Row: Theme, Font Size, Copy, Save -->
                    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; width: 100%; border-top: 1px solid rgba(255,255,255,0.06); padding-top: 8px;">
                        <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
                            <!-- Theme Toggle Button -->
                            <button type="button" onclick="toggleEditorTheme()" id="editor-theme-toggle-btn"
                                    style="padding: 5px 10px; border-radius: 8px; background-color: rgba(255,255,255,0.08); border: 1px solid rgba(197,168,128,0.3); color: #E8DFD5; font-size: 11px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                                Light Mode
                            </button>

                            <!-- Font Size Selector -->
                            <div style="display: flex; align-items: center; gap: 2px; background-color: rgba(255,255,255,0.08); padding: 2px 4px; border-radius: 8px; border: 1px solid rgba(197,168,128,0.25);">
                                <span style="font-size: 10px; color: #A89F91; text-transform: uppercase; font-weight: 600; padding: 0 3px;">Font:</span>
                                <button type="button" onclick="setEditorFontSize('12px', this)" style="padding: 2px 6px; font-size: 10.5px; color: #E8DFD5; border-radius: 4px; background: transparent; border: none; cursor: pointer;">12px</button>
                                <button type="button" onclick="setEditorFontSize('14px', this)" style="padding: 2px 6px; font-size: 10.5px; color: #1A2C24; font-weight: bold; border-radius: 4px; background-color: #C5A880; border: none; cursor: pointer;">14px</button>
                                <button type="button" onclick="setEditorFontSize('16px', this)" style="padding: 2px 6px; font-size: 10.5px; color: #E8DFD5; border-radius: 4px; background: transparent; border: none; cursor: pointer;">16px</button>
                            </div>

                            <!-- Copy Code Button -->
                            <button type="button" onclick="copyEditorCode(this)"
                                    style="padding: 5px 10px; border-radius: 8px; background-color: rgba(255,255,255,0.08); border: 1px solid rgba(197,168,128,0.3); color: #E8DFD5; font-size: 11px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                                Copy All
                            </button>
                        </div>

                        <!-- Save Changes Button -->
                        <button type="submit"
                                style="padding: 6px 16px; border-radius: 8px; background-color: #C5A880; color: #1A2C24; font-weight: 700; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(197,168,128,0.3);">
                            Save Changes
                        </button>
                    </div>
                </div>

                <!-- Textarea Code Input (Explicit High-Contrast Monospace) -->
                <div style="padding: 0; background-color: inherit;">
                    <textarea name="code" id="template-code-area" spellcheck="false"
                              style="width: 100%; min-height: 750px; height: 800px; background-color: #0E1A14 !important; color: #FAF7F2 !important; font-family: 'JetBrains Mono', 'Fira Code', Menlo, Monaco, Consolas, 'Courier New', monospace; font-size: 13.5px; line-height: 1.7; padding: 16px; border: none; outline: none; resize: vertical; display: block; box-sizing: border-box;"
                              oninput="updateEditorCounters(this)">{{ $codeContent }}</textarea>
                </div>
            </div>
        </form>
    </div>

    <!-- 3. SPLIT SIDE-BY-SIDE PANE (X-Large screens) -->
    <div id="pane-split" class="view-pane hidden">
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <!-- Left: Code Editor (Synced) -->
            <div id="split-code-box" style="background-color: #0E1A14 !important; border: 1px solid rgba(197, 168, 128, 0.35); border-radius: 24px; overflow: hidden; height: 900px; min-height: 900px; display: flex; flex-direction: column;">
                <div id="split-code-header" style="background-color: #15261E !important; border-bottom: 1px solid rgba(197, 168, 128, 0.25); padding: 12px 20px; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: #EF4444;"></span>
                        <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: #F59E0B;"></span>
                        <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: #10B981;"></span>
                        <span style="color: #D4AF37; font-family: monospace; font-size: 12px; font-weight: bold; margin-left: 6px;">{{ $meta['file'] }}</span>
                    </div>
                    <button type="button" onclick="document.getElementById('email-code-form').submit();"
                            style="padding: 5px 14px; border-radius: 8px; background-color: #C5A880; color: #1A2C24; font-weight: bold; font-size: 11px; text-transform: uppercase; border: none; cursor: pointer;">
                        Save Code
                    </button>
                </div>
                <div style="flex: 1; padding: 0; overflow-y: auto; background-color: inherit;">
                    <textarea id="split-code-area" rows="30"
                              style="width: 100%; height: 100%; min-height: 840px; background-color: #0E1A14 !important; color: #FAF7F2 !important; font-family: 'JetBrains Mono', 'Fira Code', Menlo, Monaco, Consolas, monospace; font-size: 13px; line-height: 1.6; padding: 20px; border: none; outline: none; resize: none; box-sizing: border-box;"
                              oninput="document.getElementById('template-code-area').value = this.value; updateEditorCounters(this);">{{ $codeContent }}</textarea>
                </div>
            </div>

            <!-- Right: Preview Iframe -->
            <div class="bg-[#ECE7DF] p-4 rounded-3xl border border-[#EDE4D3] shadow-xl flex flex-col" style="height: 900px; min-height: 900px;">
                <div class="flex items-center justify-between pb-2 text-xs text-[#7A6E5F]">
                    <span class="font-semibold uppercase tracking-wider">Live Output</span>
                    <button type="button" onclick="reloadIframe()" class="text-[#9B7B4B] hover:text-[#1A2C24]">Refresh</button>
                </div>
                <iframe id="split-preview-iframe" src="{{ $previewUrl }}" onload="autoResizeIframe(this)" class="w-full flex-1 rounded-2xl bg-white shadow-md border border-[#EDE4D3]" style="height: 100%; min-height: 800px; border: none;" frameborder="0"></iframe>
            </div>
        </div>
    </div>

    <!-- 4. AVAILABLE MERGE TAGS PANE -->
    <div id="pane-vars" class="view-pane hidden">
        <div class="bg-white p-4 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
            <div>
                <h3 class="font-serif font-bold text-lg text-[#1A2C24]">Dynamic Merge Tags &amp; Variables</h3>
                <p class="text-xs text-[#7A6E5F] mt-1">Click on any tag to immediately copy it to your clipboard. You can paste these directly into your HTML template.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                @foreach($meta['variables'] as $var => $desc)
                    <div class="p-3.5 sm:p-4 rounded-2xl border border-[#EDE4D3] bg-[#FAF7F2] flex items-center justify-between gap-3 group hover:border-[#C5A880] transition">
                        <div class="min-w-0 flex-1">
                            <div class="font-mono text-xs font-bold text-[#1A2C24] break-all">{{ $var }}</div>
                            <div class="text-xs text-[#7A6E5F] mt-0.5">{{ $desc }}</div>
                        </div>
                        <button type="button" onclick="copyTag('{{ addslashes($var) }}', this)"
                                class="px-3 py-1.5 rounded-lg bg-white border border-[#EDE4D3] text-[11px] font-semibold text-[#1A2C24] group-hover:bg-[#1A2C24] group-hover:text-white transition shrink-0">
                            Copy
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

<!-- Fullscreen Inspection Modal (Mobile Adaptive) -->
<div id="fullscreen-preview-modal" class="fixed inset-0 z-50 bg-[#0E1A14]/90 backdrop-blur-md hidden flex flex-col p-2 sm:p-6">
    <div class="flex items-center justify-between pb-3 text-white max-w-6xl mx-auto w-full">
        <div class="flex items-center gap-2 sm:gap-3">
            <span class="font-serif font-bold text-base sm:text-lg text-[#D4AF37]">{{ $meta['title'] }}</span>
            <span class="text-[11px] text-[#FAF7F2]/60 hidden sm:inline">(Fullscreen Inspection)</span>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ $previewUrl }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-semibold transition">Open Tab</a>
            <button type="button" onclick="closeFullscreenPreview()" class="p-1.5 sm:p-2 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 transition" title="Close (Esc)">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
    <div class="flex-1 max-w-6xl mx-auto w-full rounded-2xl overflow-hidden bg-white shadow-2xl border border-[#C5A880]/30">
        <iframe id="fullscreen-preview-iframe" src="" class="w-full h-full" style="width: 100%; height: 100%; border: none;"></iframe>
    </div>
</div>

<!-- JavaScript for Tab Switching, Preview Resizing, Zooming, and Code Editor Themes -->
<script>
    var currentScale = 1;
    var isDarkTheme = true;

    function autoResizeIframe(iframe) {
        if (!iframe) return;
        try {
            if (iframe.contentWindow && iframe.contentWindow.document && iframe.contentWindow.document.body) {
                var doc = iframe.contentWindow.document;
                var body = doc.body;
                var html = doc.documentElement;
                var height = Math.max(
                    body.scrollHeight || 0,
                    body.offsetHeight || 0,
                    html.clientHeight || 0,
                    html.scrollHeight || 0,
                    html.offsetHeight || 0
                );
                if (height > 300) {
                    iframe.style.height = (height + 50) + 'px';
                }
            }
        } catch (e) {
            iframe.style.height = '1100px';
        }
    }

    function switchView(viewName) {
        // Hide all panes
        document.querySelectorAll('.view-pane').forEach(function(pane) {
            pane.classList.add('hidden');
        });

        // Deactivate all tab buttons
        document.querySelectorAll('.view-tab-btn').forEach(function(btn) {
            btn.classList.remove('bg-[#1A2C24]', 'text-white');
            btn.classList.add('bg-white', 'text-[#7A6E5F]');
        });

        // Show selected pane
        var targetPane = document.getElementById('pane-' + viewName);
        if (targetPane) {
            targetPane.classList.remove('hidden');
        }

        // Activate button
        var targetBtn = document.getElementById('tab-btn-' + viewName);
        if (targetBtn) {
            targetBtn.classList.add('bg-[#1A2C24]', 'text-white');
            targetBtn.classList.remove('bg-white', 'text-[#7A6E5F]');
        }

        if (viewName === 'split') {
            var splitFrame = document.getElementById('split-preview-iframe');
            if (splitFrame) {
                splitFrame.src = splitFrame.src;
            }
        }

        if (viewName === 'preview') {
            var mainFrame = document.getElementById('preview-iframe');
            if (mainFrame) {
                setTimeout(function() { autoResizeIframe(mainFrame); }, 200);
            }
        }
    }

    function setPreviewWidth(width, btn) {
        var container = document.getElementById('preview-frame-container');
        if (container) {
            container.style.maxWidth = width;
        }

        document.querySelectorAll('.viewport-btn').forEach(function(b) {
            b.classList.remove('active', 'bg-[#1A2C24]', 'text-white');
            b.classList.add('bg-white', 'text-[#7A6E5F]');
        });

        if (btn) {
            btn.classList.add('active', 'bg-[#1A2C24]', 'text-white');
            btn.classList.remove('bg-white', 'text-[#7A6E5F]');
        }

        var mainFrame = document.getElementById('preview-iframe');
        if (mainFrame) {
            setTimeout(function() { autoResizeIframe(mainFrame); }, 250);
        }
    }

    function setPreviewZoom(scale, btn) {
        currentScale = scale;
        var container = document.getElementById('preview-frame-container');
        if (container) {
            container.style.transform = 'scale(' + scale + ')';
            container.style.transformOrigin = 'top center';
        }

        document.querySelectorAll('.zoom-btn').forEach(function(b) {
            b.classList.remove('active', 'bg-[#1A2C24]', 'text-white');
            b.classList.add('bg-white', 'text-[#7A6E5F]');
        });

        if (btn) {
            btn.classList.add('active', 'bg-[#1A2C24]', 'text-white');
            btn.classList.remove('bg-white', 'text-[#7A6E5F]');
        }
    }

    function toggleEditorTheme() {
        isDarkTheme = !isDarkTheme;
        var box = document.getElementById('code-editor-box');
        var header = document.getElementById('code-editor-header');
        var area = document.getElementById('template-code-area');
        var btn = document.getElementById('editor-theme-toggle-btn');
        var splitBox = document.getElementById('split-code-box');
        var splitHeader = document.getElementById('split-code-header');
        var splitArea = document.getElementById('split-code-area');

        if (isDarkTheme) {
            // Dark Sanctuary
            if (box) box.style.setProperty('background-color', '#0E1A14', 'important');
            if (header) header.style.setProperty('background-color', '#15261E', 'important');
            if (area) {
                area.style.setProperty('background-color', '#0E1A14', 'important');
                area.style.setProperty('color', '#FAF7F2', 'important');
            }
            if (splitBox) splitBox.style.setProperty('background-color', '#0E1A14', 'important');
            if (splitHeader) splitHeader.style.setProperty('background-color', '#15261E', 'important');
            if (splitArea) {
                splitArea.style.setProperty('background-color', '#0E1A14', 'important');
                splitArea.style.setProperty('color', '#FAF7F2', 'important');
            }
            if (btn) {
                btn.innerHTML = 'Light Mode';
                btn.style.color = '#E8DFD5';
                btn.style.backgroundColor = 'rgba(255,255,255,0.08)';
            }
        } else {
            // Light Crisp Minimal
            if (box) box.style.setProperty('background-color', '#FFFFFF', 'important');
            if (header) header.style.setProperty('background-color', '#F5EFE6', 'important');
            if (area) {
                area.style.setProperty('background-color', '#FFFFFF', 'important');
                area.style.setProperty('color', '#1A2C24', 'important');
            }
            if (splitBox) splitBox.style.setProperty('background-color', '#FFFFFF', 'important');
            if (splitHeader) splitHeader.style.setProperty('background-color', '#F5EFE6', 'important');
            if (splitArea) {
                splitArea.style.setProperty('background-color', '#FFFFFF', 'important');
                splitArea.style.setProperty('color', '#1A2C24', 'important');
            }
            if (btn) {
                btn.innerHTML = 'Dark Mode';
                btn.style.color = '#1A2C24';
                btn.style.backgroundColor = '#EDE4D3';
            }
        }
    }

    function setEditorFontSize(size, btn) {
        var area = document.getElementById('template-code-area');
        var splitArea = document.getElementById('split-code-area');
        if (area) area.style.fontSize = size;
        if (splitArea) splitArea.style.fontSize = size;

        var parent = btn.parentElement;
        if (parent) {
            parent.querySelectorAll('button').forEach(function(b) {
                b.style.backgroundColor = 'transparent';
                b.style.color = isDarkTheme ? '#E8DFD5' : '#1A2C24';
                b.style.fontWeight = 'normal';
            });
        }
        btn.style.backgroundColor = '#C5A880';
        btn.style.color = '#1A2C24';
        btn.style.fontWeight = 'bold';
    }

    function updateEditorCounters(area) {
        var text = area.value || '';
        var charCount = text.length;
        var lineCount = text.split('\n').length;
        var counter = document.getElementById('char-counter');
        if (counter) {
            counter.innerText = 'Lines: ' + lineCount + ' | Chars: ' + charCount;
        }
    }

    function copyEditorCode(btn) {
        var area = document.getElementById('template-code-area');
        if (!area) return;
        navigator.clipboard.writeText(area.value).then(function() {
            var original = btn.innerText;
            btn.innerText = 'Copied!';
            btn.style.backgroundColor = '#10B981';
            btn.style.color = '#FFFFFF';
            setTimeout(function() {
                btn.innerText = original;
                btn.style.backgroundColor = 'rgba(255,255,255,0.08)';
                btn.style.color = isDarkTheme ? '#E8DFD5' : '#1A2C24';
            }, 1500);
        });
    }

    function openFullscreenPreview() {
        var modal = document.getElementById('fullscreen-preview-modal');
        var ifr = document.getElementById('fullscreen-preview-iframe');
        if (modal && ifr) {
            ifr.src = "{{ $previewUrl }}";
            modal.classList.remove('hidden');
        }
    }

    function closeFullscreenPreview() {
        var modal = document.getElementById('fullscreen-preview-modal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function reloadIframe() {
        var ifr = document.getElementById('preview-iframe');
        if (ifr) {
            ifr.src = ifr.src;
            setTimeout(function() { autoResizeIframe(ifr); }, 500);
        }
        var splitIfr = document.getElementById('split-preview-iframe');
        if (splitIfr) {
            splitIfr.src = splitIfr.src;
        }
    }

    function copyTag(text, btnElement) {
        navigator.clipboard.writeText(text).then(function() {
            var originalText = btnElement.innerText;
            btnElement.innerText = 'Copied!';
            btnElement.classList.add('bg-emerald-600', 'text-white');
            setTimeout(function() {
                btnElement.innerText = originalText;
                btnElement.classList.remove('bg-emerald-600', 'text-white');
            }, 1500);
        });
    }

    // Escape key listener to close fullscreen preview
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeFullscreenPreview();
        }
    });

    // Auto-resize on initial window load
    window.addEventListener('load', function() {
        var ifr = document.getElementById('preview-iframe');
        if (ifr) {
            setTimeout(function() { autoResizeIframe(ifr); }, 400);
            setTimeout(function() { autoResizeIframe(ifr); }, 1200);
        }
        var area = document.getElementById('template-code-area');
        if (area) {
            updateEditorCounters(area);
        }
    });
</script>
@endsection

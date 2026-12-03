// Tab Item that displays configs
import ApiUrl from './components/ApiUrl.vue.js';
import SelectGroup from './components/VSelectGroup.vue.js';
import SelectOrdered from './components/VSelectOrdered.vue.js';
import BibleLimitsByWidth from './components/ParLim.vue.js';
import DefaultBiblesByLanguage from './components/DefaultBiblesByLanguage/DefaultBiblesByLanguage.vue.js';
import Rules from './components/FormRules.vue.js';
import LandingPassage from './components/LandingPassage.vue.js';

var components = {
    ApiUrl,
    SelectGroup,
    SelectOrdered,
    BibleLimitsByWidth,
    DefaultBiblesByLanguage,
    LandingPassage
};

const tpl = `
    <template v-for='config in tab.options'>
        <v-sheet 
            v-if='configIf(config)' 
            :class='classes(config)'
            :color='!apiIf(config) ? "#ccc" : ""'
        >
            <div 
                v-if='op(config).label_width !== 0 && configIf(config)' 
                class='d-inline-block float-left ma-3'
                :class="{'text-left': op(config).type == 'section', 'text-right': op(config).type != 'section'}"
                :style="{'width': op(config).label_width || '25%','max-width': op(config).label_max_width || '235px'}"
            >
                <b>{{op(config).label}}</b>
            </div>
            <div 
                class='d-inline-block float-left'
                ssstyle='max-width: {{op(config).comp_width || 500px}};'
                :style="{'width': op(config).comp_width || '50%','max-width': op(config).comp_max_width || '550px'}"
            >
                <component 
                    :is='formComponent(config)' 
                    v-model='options[config]'
                    v-bind='configProps(config)'
                    :disabled='disabled(config)'
                ></component>

                <v-sheet v-if='!hasSubLabel(config) || op(config).sublabel' v-html="op(config).desc" class='mt-1'></v-sheet>
            </div>
            <div v-if='!apiIf(config)' class='d-inline-block float-left ml-4 w-33'>
                <v-alert v-if='bootstrap.usingMainApi' type='warning' density='default' variant='outlined' class='pa-1 text-body-2'>
                    This feature is not available with the main Bible SuperSearch API. &nbsp;
                    Please install our API to use this feature.
                </v-alert>

                <v-alert v-else type='warning' density='default' variant='outlined' class='pa-1 text-body-2'>
                    {{op(config).if_api_desc || "This feature is not enabled on your Bible SuperSearch API."}}
                    <br />
                    Please enable this feature on your Bible SuperSearch API settings page.
                </v-alert>
            </div>
            <div v-if='debug && configIf(config)' class='d-inline-block float-left w-25 text-pre-wrap'>{{options[config]}}</div>
            <div style='clear: both;'></div>
        </v-sheet>
    </template>
`;

export default {
    inject: ['bootstrap'],
    template: tpl,
    props: {
        tab: {
            type: Object,
            required: true
        },            
        options: {
            type: Object,
            required: true
        },               
    },
    components: components,
    data() {
        return {
            debug: false,
            rules: Rules
        }
    },
    provide() {
        return {
            enabledLanguages: Vue.computed(() => this.enabledLanguages),
            enabledBibles: Vue.computed(() => this.enabledBibles),
            debug: this.debug
        }
    },
    computed: {
        enabledLanguages() {
            var t = this;
            return this.bootstrap.statics.languages.filter(function(lang) {
                if(t.options.enableAllLanguages) {
                    return true;
                }
                
                if(t.options.languageList && t.options.languageList.length > 0) {
                    if(t.options.language == lang.value) {
                        return true;
                    }
                    
                    if(t.options.languageList.includes(lang.value)) {
                        return true;
                    }

                    return false;
                }

                return true
            });
        },
        defaultStrongsDictionaries() {
            var list = this.bootstrap.statics.volumes.strongs.slice() || [];

            

            return list;
        },
        enabledBibles() {
            var t = this;

            return this.bootstrap.statics.bibles.slice();
            
            // currently NOT filtering Bibles
            return this.bootstrap.statics.bibles.filter(function(bible) {
                if(t.options.enableAllBibles) {
                    return true;
                }

                if(t.options.enabledBibles && t.options.enabledBibles.length > 0) {
                    if(t.options.enabledBibles.includes(bible.value)) {
                        return true;
                    }

                    return false;
                }

                return true;
            });
        },
        optionProps() {
            return this.bootstrap.option_props[this.tab.id];
        }
    },
    methods: {
        op(config) {
            return this.optionProps[config] || null;
        },
        formComponent(config) {
            var prop = this.op(config);

            if(prop.v_component) {
                if(prop.v_component[0] != 'v' && !components[prop.v_component]) {
                    alert('Component missing ' + prop.v_component);
                }

                return prop.v_component;
            }

            var map = {
                select: 'v-select',
                checkbox: 'v-switch',
                integer: 'v-text-field',
                section: 'v-header',
                textarea: 'v-textarea'
            };

            var c = map[prop.type] || 'v-text-field';

            return c;
        },
        configProps(config) {
            var prop = this.op(config),
                bind = prop.vue_props || {},
                t = this;

            if(prop.v_no_attr) {
                return null;
            }

            // bind.label = bind.label || prop.label;
            // bind.hint = bind.hint || prop.desc; // needs to allow HTML

            if(this.hasSubLabel(config)) {
                bind.label = prop.sublabel || prop.desc;
            } 

            // For selects / autocompletes
            bind.items = bind.items || prop.items;

            if(bind.items && typeof bind.items == 'string') {
                bind.items = this.bootstrap.statics[bind.items] || [];
            }

            bind['item-title'] = 'label';
            bind['item-value'] = 'value';

            bind['item-props'] = function(item) {
                var props = item.itemProps || {};
                props.density = 'compact';
                return props;
            }

            bind.variant = 'outlined';
            bind.density = 'compact';
            bind.multiple = prop.multiple || false;
            bind['hide-details'] = 'auto';

            if(Array.isArray(prop.rules)) {                
                bind['rules'] = [];

                prop.rules.forEach(function(r) {
                    if(typeof t.rules[r] == 'function') {
                        bind['rules'].push(v => t.rules[r](v, prop));
                    } 
                });
            }

            // For checkboxes / switches
            // bind['true-value'] = '1';
            // bind['false-value'] = '0';
            bind['color'] = 'primary';

            return bind;
        },
        configIf(config) {
            var prop = this.op(config);

            if(prop.type == 'hidden' || prop.hidden) {
                return false;
            }

            // Special cases

            if(config === 'formatButtonsToggle') {
                return this.options.formatButtons !== 'none';
            }

            if(config === 'strongsDialogSearchLink') {
                return this.options.strongsOpenClick !== 'none';
            }

            if(config === 'gospelButtonUrl') {
                return this.options.gospelButton === 'url';
            }

            if(config === 'gospelVerses') {
                return this.options.gospelButton === 'verses';
            }

            if(config === 'audioBibleDisplayThreshold') {
                return this.options.audioBible && this.options.audioBibleDisplay === 'threshold';
            }

            // End special cases

            if(prop.if_conditions) {
                var ifAnd = prop.if_conditions.split(',');
                
                for(var i = 0; i < ifAnd.length; i++) {
                    var vv = ifAnd[i].split('|');

                    if(vv[1] == 'false') {
                        if(this.options[vv[0]]) {
                            return false;
                        }
                    } else {
                        if(!this.options[vv[0]]) {
                            return false; 
                        }
                    }
                }

                return true;
            }

            return true;
        },
        apiIf(config) {
            var prop = this.op(config);

            if(prop.type == 'hidden' || prop.hidden) {
                return false;
            }

            // Special cases
            // End special cases

            if(prop.if_api) {
                var ifAnd = prop.if_api.split(',');
                
                for(var i = 0; i < ifAnd.length; i++) {
                    var vv = ifAnd[i].split('|');

                    if(vv[1] == 'false') {
                        if(this.bootstrap.statics[vv[0]]) {
                            return false;
                        }
                    } else {
                        if(!this.bootstrap.statics[vv[0]]) {
                            return false; 
                        }
                    }
                }

                return true;
            }

            return true;
        },
        classes(config) {
            var classList = 'mb-4';

            return classList;
        },
        disabled(config) {
            return !this.apiIf(config);
        },
        hasSubLabel(config) {
            var comp = this.formComponent(config);
            return (comp == 'v-switch' || comp == 'v-checkbox');
        },
        descBr(config) {
            var comp = this.formComponent(config);
            return !(comp == 'v-switch' || comp == 'v-checkbox');
        }
    }
}